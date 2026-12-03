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
        'id_produksi',
        'tanggal_produksi',
        'jumlah_produksi',
        'shift',
        'status',
        'catatan_produksi',
        'id_produk',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk', // kensps 2 ? karna atas adalah tabel yang di tuju sementara disamping tabel yang di ambil
        );
    }
}