<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaksi2;

class Laporan extends Component
{
    public function render()
    {
        $semuaTransaksi = Transaksi2::where('status', 'selesai')->get();
        return view('livewire.laporan')->with([
            'semuaTransaksi' => $semuaTransaksi
        ]);
    }
}
