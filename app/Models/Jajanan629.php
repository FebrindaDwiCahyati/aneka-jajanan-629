<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jajanan629 extends Model
{
    use HasFactory;

    protected $table = 'jajanan629s';

    protected $fillable = [
        'kode_menu',
        'nama_jajanan',
        'kategori',
        'harga',
        'stok',
        'status_produk',
        'keterangan',
    ];
}