<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->latest()
            ->get();

        $totalPrice = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        return view('customer.cart', compact('cartItems', 'totalPrice'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock < 1) {
            return back()->with('error', 'Maaf, stok barang sedang habis!');
        }

        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $id)
                    ->first();

        if ($cart) {
            if ($cart->quantity + 1 > $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
            }

            $cart->update([
                'quantity' => $cart->quantity + 1
            ]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'quantity' => 1
            ]);
        }

        return back()->with('success', 'Barang ' . $product->name . ' berhasil masuk keranjang!');
    }

    public function remove($id)
    {
        $cart = Cart::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
        $cart->delete();

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }

    /**
     * FUNGSI CHECKOUT
     * Memindahkan data keranjang ke tabel orders dan order_items
     */
    public function checkout(Request $request)
    {
        // 1. Ambil semua item di keranjang user
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang Anda kosong, tidak bisa checkout.');
        }

        // 2. Gunakan Database Transaction untuk keamanan data
        DB::beginTransaction();

        try {
            // Hitung total harga
            $totalAmount = $cartItems->sum(function($item) {
                return $item->product->price * $item->quantity;
            });

            // 3. Buat data di tabel ecommerce_orders
            $order = Order::create([
                'user_id'          => Auth::id(),
                'invoice_number'   => 'INV-' . strtoupper(Str::random(10)), // Generate Invoice unik
                'total_amount'     => $totalAmount,
                'status'           => 'pending',
                'shipping_address' => Auth::user()->address ?? 'Alamat belum diatur', // Ambil dari data user
            ]);

            // 4. Looping item keranjang ke tabel ecommerce_order_items
            foreach ($cartItems as $item) {
                // Pastikan stok masih cukup sebelum dikurangi
                if ($item->product->stock < $item->quantity) {
                    throw new \Exception('Stok produk ' . $item->product->name . ' tidak mencukupi.');
                }

                OrderItem::create([
                    'order_id'          => $order->id,
                    'product_id'        => $item->product_id,
                    'quantity'          => $item->quantity,
                    'price_at_purchase' => $item->product->price, // Harga saat dibeli
                ]);

                // 5. Kurangi stok produk
                $item->product->decrement('stock', $item->quantity);
            }

            // 6. Hapus semua item di keranjang user setelah checkout berhasil
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return redirect()->route('customer.orders')->with('success', 'Checkout berhasil! Pesanan Anda sedang diproses.');

        } catch (\Exception $e) {
            // Jika ada satu saja yang gagal, batalkan semua perubahan database
            DB::rollback();
            return back()->with('error', 'Gagal melakukan checkout: ' . $e->getMessage());
        }
    }
}