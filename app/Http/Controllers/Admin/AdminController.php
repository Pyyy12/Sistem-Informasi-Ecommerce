<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Tampilan Dashboard Admin
     */
   public function index()
    {
        $total_orders = Order::count();
        $recent_orders = Order::with('user')->latest()->take(5)->get();
        
        // PERBAIKAN: Ganti 'total_price' menjadi 'total_amount' sesuai database Anda
        $total_revenue = Order::where('status', 'completed')->sum('total_amount');
        
        $total_customers = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact('total_orders', 'recent_orders', 'total_revenue', 'total_customers'));
    }

    /**
     * Tampilan Daftar Pesanan Masuk (Index Pesanan)
     */
    public function orders()
    {
        // Mengambil pesanan dengan pagination agar responsive
        $orders = Order::with('user')->latest()->paginate(10);
        
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Update Status Pesanan (Pending -> Processing -> Completed)
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        // Logika sederhana untuk menaikkan status
        if ($order->status == 'pending') {
            $order->status = 'processing';
        } elseif ($order->status == 'processing') {
            $order->status = 'completed';
        }

        $order->save();

        return redirect()->back()->with('success', 'Status pesanan #' . $id . ' berhasil diperbarui!');
    }
    /**
 * Tampilkan Detail Pesanan spesifik
 */
public function showOrder($id)
{
    // Mengambil order dengan item dan produknya
    $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);

    return view('admin.orders.show', compact('order'));
}
}