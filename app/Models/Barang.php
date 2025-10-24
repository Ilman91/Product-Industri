<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = ['id','nama_barang','merk','harga','stok',];
    
    public $timestamps = true;
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
