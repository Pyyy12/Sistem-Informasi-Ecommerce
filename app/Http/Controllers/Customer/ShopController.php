<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Gunakan Facade DB yang diimport
use Illuminate\Http\RedirectResponse; // Tambahkan untuk type-hinting return

class ShopController extends Controller
{
    /**
     * Menampilkan daftar semua produk di halaman katalog.
     */
    public function index(): View
    {
        // Tetap menggunakan eager loading 'category' untuk efisiensi
        $products = Product::with('category')
            ->where('stock', '>', 0) // Opsional: Hanya tampilkan produk yang ada stok
            ->latest()
            ->get();
        
        return view('customer.katalog', compact('products'));
    }

    /**
     * Menampilkan detail produk berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        
        return view('customer.product-detail', compact('product'));
    }

    /**
     * Menampilkan daftar riwayat pesanan milik customer yang sedang login.
     */
    public function orders(): View
    {
        $orders = Order::where('user_id', Auth::id())
                    ->with(['orderItems.product'])
                    ->latest()
                    ->paginate(10); // Gunakan paginate agar tidak berat jika pesanan sudah banyak

        return view('customer.orders', compact('orders'));
    }

    /**
     * Menampilkan rincian pesanan secara spesifik berdasarkan ID pesanan.
     */
    public function showOrder(string $id): View
    {
        // Pastikan hanya bisa melihat pesanan miliknya sendiri
        $order = Order::where('user_id', Auth::id())
                    ->with(['orderItems.product'])
                    ->findOrFail($id);

        return view('customer.orders-detail', compact('order'));
    }

    /**
     * Logika untuk membatalkan pesanan (hanya jika status masih 'pending')
     */
    public function cancelOrder(string $id): RedirectResponse
    {
        // Ambil data dengan penguncian (lock) jika perlu untuk mencegah race condition
        $order = Order::where('user_id', Auth::id())
                    ->where('status', 'pending')
                    ->findOrFail($id);

        DB::beginTransaction();
        try {
            // Mengembalikan stok produk menggunakan loop item
            foreach ($order->orderItems as $item) {
                // Pastikan produk masih ada sebelum increment
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            // Mengubah status pesanan menjadi dibatalkan
            $order->update(['status' => 'cancelled']);

            DB::commit();
            return back()->with('success', 'Pesanan berhasil dibatalkan dan stok telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            // Catat log error jika diperlukan: \Log::error($e->getMessage());
            return back()->with('error', 'Gagal membatalkan pesanan. Silakan coba lagi nanti.');
        }
    }
}