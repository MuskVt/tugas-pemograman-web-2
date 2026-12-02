<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


#[Fillable(['nama_produk', 'id_produk', 'kategori', 'harga'])]
class Produk extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_produk';

    public $incrementing = false;

    protected $keyType = 'string';
}
