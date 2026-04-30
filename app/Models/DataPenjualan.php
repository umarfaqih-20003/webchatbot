<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPenjualan extends Model
{
    use HasFactory;

    protected $table = 'data_penjualan';

    protected $primaryKey = 'id_trx';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['trx_datetime', 'nama_produk', 'deskripsi', 'harga', 'status'];
}