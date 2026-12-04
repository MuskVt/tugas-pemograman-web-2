<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Produk;

class Produksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_produksi',
        'tanggal_produksi',
        'jumlah_produksi',
        'shift',
        'status',
        'catatan_produksi',
        'kode_produk',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(
            Produk::class,
            'kode_produk',
            'kode_produk', // kensps 2 ? karna atas adalah tabel yang di tuju sementara disamping tabel yang di ambil
        );
    }
}