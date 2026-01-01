<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database (opsional jika nama tabel sudah 'order_items').
     * Berdasarkan gambar designer Anda, jika nama tabelnya 'ecommerce_order_items', aktifkan baris di bawah:
     */
    // protected $table = 'ecommerce_order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price_at_purchase', // Menyimpan harga produk saat transaksi terjadi
    ];

    /**
     * Relasi ke Order: Item ini merupakan bagian dari sebuah pesanan.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke Product: Item ini merujuk pada produk tertentu.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}