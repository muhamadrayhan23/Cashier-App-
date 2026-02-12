<?php

namespace App\Livewire;

use App\Models\Produk as ModelProduk;
use Livewire\Component;
use Livewire\WithFileUploads;

class Produk extends Component
{
    use WithFileUploads;

    public $pilihanMenu = 'lihat';
    public $nama;
    public $kategori;
    public $kode;
    public $harga;
    public $stok;
    public $gambar;
    public $produkTerpilih;
    public $kategoriFilter = '';

    public function mount()
    {
        if (auth()->user()->peran != 'admin') {
            abort(403);
        }
    }

    public function pilihEdit($id)
    {
        $this->produkTerpilih = ModelProduk::findOrFail($id);
        $this->nama = $this->produkTerpilih->nama;
        $this->kategori = $this->produkTerpilih->kategori;
        $this->kode = $this->produkTerpilih->kode;
        $this->harga = $this->produkTerpilih->harga;
        $this->stok = $this->produkTerpilih->stok;
        $this->pilihanMenu = 'edit';
    }

    public function simpanEdit()
    {
        $this->validate([
            'nama' => 'required',
            'kode' => ['required', 'unique:produks,kode,' . $this->produkTerpilih->id],
            'harga' => 'required',
            'stok' => 'required',
            'gambar' => 'nullable|image|max:2048'
        ], [
            'nama.required' => 'Nama harus diisi',
            'kode.required' => 'Kode harus diisi',
            'kode.unique' => 'Kode telah digunakan',
            'harga.required' => 'Harga harus diisi',
            'stok.required' => 'Stok harus diisi',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 5MB'
        ]);

        $simpan = $this->produkTerpilih;
        $simpan->nama = $this->nama;
        $simpan->kategori = $this->kategori;
        $simpan->kode = $this->kode;
        $simpan->stok = $this->stok;
        $simpan->harga = $this->harga;

        // Jika ada gambar baru, simpan gambar
        if ($this->gambar) {
            $path = $this->gambar->store('images', 'public');
            $simpan->gambar = $path;
        }

        $simpan->save();

        $this->reset();
        $this->pilihanMenu = 'lihat';
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'kode' => ['required', 'unique:produks,kode'],
            'harga' => 'required',
            'stok' => 'required',
            'gambar' => 'required|image|max:2048'
        ], [
            'nama.required' => 'Nama harus diisi',
            'kode.required' => 'Kode harus diisi',
            'kode.unique' => 'Kode telah digunakan',
            'harga.required' => 'Harga harus diisi',
            'stok.required' => 'Stok harus diisi',
            'gambar.required' => 'Gambar harus diunggah',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 5MB'
        ]);

        $path = $this->gambar->store('images', 'public');

        $simpan = new ModelProduk();
        $simpan->nama = $this->nama;
        $simpan->kategori = $this->kategori;
        $simpan->kode = $this->kode;
        $simpan->stok = $this->stok;
        $simpan->harga = $this->harga;
        $simpan->gambar = $path;
        $simpan->save();

        $this->reset(['nama', 'kategori', 'kode', 'stok', 'harga', 'gambar']);
        $this->pilihanMenu = 'lihat';
    }

    public function pilihMenu($menu)
    {
        $this->pilihanMenu = $menu;
    }

    public function pilihHapus($id)
    {
        $this->produkTerpilih = ModelProduk::findOrFail($id);
        $this->pilihanMenu = 'hapus';
    }

    public function hapus()
    {
        $this->produkTerpilih->delete();
        $this->reset();
    }

    public function filter()
    {
        $this->pilihanMenu = 'lihat';
    }

    public function render()
    {
        $query = ModelProduk::query();

        if ($this->kategoriFilter) {
            $query->where('kategori', $this->kategoriFilter);
        }

        return view('livewire.produk', [
            'semuaProduk' => $query->get(),
        ]);
    }

}
