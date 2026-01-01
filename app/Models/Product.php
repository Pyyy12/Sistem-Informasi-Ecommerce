<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'category_id', // Pastikan kolom ini ada di database Anda
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        
    ];

    /**
     * Relasi ke Kategori (Setiap produk milik satu kategori).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}