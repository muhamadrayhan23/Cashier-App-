<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi2 extends Model
{
    protected $fillable = ['kode', 'total', 'status'];
    public function detailTransaksi()
    {
        return $this->hasMany(DetilTransaksi::class);
    }

}
