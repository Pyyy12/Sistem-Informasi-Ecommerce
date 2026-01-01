<x-app-layout>
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen bg-gray-100">
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:flex md:flex-col">
            <div class="p-6 flex items-center justify-between text-left">
                <span class="text-2xl font-black text-indigo-600 tracking-tighter">LUXESHOP</span>
            </div>
            <nav class="flex-1 px-4 space-y-2 text-left">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 text-gray-600 hover:bg-gray-50 rounded-2xl font-bold transition">Dashboard</a>
                <a href="{{ route('admin.orders') }}" class="flex items-center p-3 bg-indigo-50 text-indigo-600 rounded-2xl font-bold transition">Pesanan Masuk</a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b h-16 flex items-center justify-between px-10 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.orders') }}" class="p-2 bg-gray-50 rounded-lg text-gray-400 hover:text-indigo-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <h1 class="text-xl font-black text-gray-800 uppercase tracking-tight">Detail Pesanan #{{ $order->id }}</h1>
                </div>
            </header>

            <main class="p-6 md:p-10 text-left">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                                <h3 class="font-black text-gray-800 uppercase text-xs tracking-widest">Produk yang Dibeli</h3>
                            </div>
                            <div class="divide-y divide-gray-50">
                                @foreach($order->orderItems as $item)
                                <div class="p-6 flex items-center gap-6">
                                    <img src="{{ asset('storage/'.$item->product->image) }}" class="w-20 h-20 object-cover rounded-2xl border border-gray-100">
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800">{{ $item->product->name }}</h4>
                                        <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">
                                            {{ $item->quantity }} x Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-black text-indigo-600 tracking-tight">Rp {{ number_format($item->quantity * $item->price_at_purchase, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="p-8 bg-indigo-600 flex justify-between items-center text-white">
                                <span class="font-bold uppercase text-xs tracking-[0.2em] opacity-80">Total Pembayaran</span>
                                <span class="text-2xl font-black italic uppercase">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8">
                            <h3 class="font-black text-gray-400 uppercase text-[10px] tracking-[0.2em] mb-6">Informasi Customer</h3>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Nama Lengkap</p>
                                    <p class="font-bold text-gray-800 uppercase italic">{{ $order->user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Alamat Pengiriman</p>
                                    <p class="text-sm font-medium text-gray-600 leading-relaxed">{{ $order->shipping_address }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Metode Pembayaran</p>
                                    <p class="text-sm font-bold text-indigo-600 uppercase">{{ $order->payment_method ?? 'Transfer Bank' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-8">
                            <h3 class="font-black text-gray-400 uppercase text-[10px] tracking-[0.2em] mb-6">Kelola Status</h3>
                            <div class="flex items-center justify-between mb-6">
                                <span class="text-xs font-bold text-gray-400 uppercase">Status Saat Ini</span>
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase shadow-sm
                                    {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-600' : 
                                       ($order->status == 'processing' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600') }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            
                            @if($order->status != 'completed')
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="w-full py-4 bg-gray-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-black transition shadow-xl">
                                    {{ $order->status == 'pending' ? 'Terima & Proses' : 'Selesaikan Pesanan' }}
                                </button>
                            </form>
                            @else
                            <div class="p-4 bg-green-50 text-green-600 rounded-2xl text-center text-[10px] font-black uppercase tracking-widest">
                                Pesanan Selesai
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>