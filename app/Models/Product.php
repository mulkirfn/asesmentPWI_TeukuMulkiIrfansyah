<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // inisialisasi tabel products
    protected $table = 'products';

    // inisialisasi primary key di dalam tabel
    protected $primaryKey = 'id_product';

    // inisialisasi kolom yang dapat diisi secara massal
    protected $fillable = [
        'name_product',
        'stock_product',
        'price_product',
        'desc_product',
        'id_category',
    ];
}
