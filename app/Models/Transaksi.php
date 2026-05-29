<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Nama tabel di database kamu
    protected $table = 'tb_transaksi'; 
    
    // Primary key-nya bukan 'id' tapi 'id_transaksi' sesuai screenshot
    protected $primaryKey = 'id_transaksi'; 

    // Matikan timestamps karena di tabel kamu ga ada created_at/updated_at
    public $timestamps = false; 

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_pelanggan',
        'tanggal',
        'total_harga',
        'payment_method',
        'payment_info'
    ];
}