<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_produk', 'kode_produk', 'kategori', 'harga'])]
class Produk extends Model
{
    use HasFactory;

    protected $primaryKey = 'kode_produk';

    public $incrementing = false;

    protected $keyType = 'string';

    public function produksis(): HasMany
    {
        return $this->hasMany(Produksi::class, 'kode_produk', 'kode_produk');  // agar memunculkan data produksi pada model produk
    }
}
