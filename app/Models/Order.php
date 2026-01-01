<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database (opsional jika nama tabel sudah 'orders').
     * Jika di database Anda menggunakan 'ecommerce_orders', aktifkan baris di bawah:
     */
    // protected $table = 'ecommerce_orders';

    protected $fillable = [
        'user_id',
        'invoice_number',
        'total_amount',
        'status',
        'shipping_address',
    ];

    /**
     * Relasi ke User: Satu pesanan dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke OrderItems: Satu pesanan memiliki banyak rincian item produk.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}