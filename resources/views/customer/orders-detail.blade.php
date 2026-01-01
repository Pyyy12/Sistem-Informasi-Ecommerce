<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen text-left">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <nav class="flex mb-5 text-gray-400 text-xs font-bold uppercase tracking-widest" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('customer.dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 11 7.293 7.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg>
                            <a href="{{ route('customer.orders') }}" class="hover:text-indigo-600">Pesanan</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 11 7.293 7.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg>
                            <span class="text-indigo-600 italic">{{ $order->invoice_number }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-4xl font-black text-gray-800 tracking-tight italic uppercase">Rincian Transaksi</h2>
                    <p class="text-gray-500 mt-1 font-medium">Terima kasih telah berbelanja di LuxeShop.</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="window.print()" class="px-6 py-3 bg-white border border-gray-200 text-gray-600 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                        Cetak Invoice
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                            <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Item yang Dipesan</h4>
                            <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">{{ $order->orderItems->count() }} Produk</span>
                        </div>
                        <div class="p-8 space-y-6">
                            @foreach($order->orderItems as $item)
                                <div class="flex items-center gap-6">
                                    <div class="relative">
                                        <img src="{{ asset('storage/'.$item->product->image) }}" class="w-24 h-24 object-cover rounded-3xl border border-gray-100 shadow-sm" alt="{{ $item->product->name }}">
                                        <span class="absolute -top-2 -right-2 bg-gray-900 text-white text-[10px] font-black w-6 h-6 flex items-center justify-center rounded-full border-2 border-white">
                                            {{ $item->quantity }}
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h5 class="font-black text-gray-800 text-lg italic tracking-tight truncate">{{ $item->product->name }}</h5>
                                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">
                                            Harga Satuan: Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-black text-gray-900 text-lg tracking-tighter italic">
                                            Rp {{ number_format($item->quantity * $item->price_at_purchase, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 md:p-10">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6">Tujuan Pengiriman</h4>
                        <div class="flex items-start gap-4 text-gray-600">
                            <div class="p-3 bg-gray-50 rounded-2xl text-indigo-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="font-black text-gray-800 text-lg italic leading-none mb-2">{{ Auth::user()->name }}</p>
                                <p class="text-sm font-medium leading-relaxed">{{ $order->shipping_address ?? 'Alamat lengkap tidak tersedia' }}</p>
                                <p class="text-sm font-bold text-gray-400 mt-2">{{ Auth::user()->phone ?? 'No. Telp tidak tersedia' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1 space-y-6">
                    
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-6 italic">Status Pesanan</h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-gray-400 uppercase">Status</span>
                                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm
                                    {{ $order->status == 'pending' ? 'bg-yellow-50 text-yellow-600' : 
                                       ($order->status == 'cancelled' ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600') }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-gray-400 uppercase">Waktu Pesan</span>
                                <span class="text-xs font-black text-gray-800 italic">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <hr class="border-gray-50 my-4">
                            @if($order->status == 'pending')
                                <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                    @csrf @method('PATCH')
                                    <button class="w-full py-4 bg-red-50 text-red-600 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-red-100 transition shadow-sm shadow-red-100/50">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="bg-indigo-600 rounded-[2.5rem] shadow-2xl shadow-indigo-200 p-8 text-white relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500 rounded-full opacity-20"></div>
                        
                        <h4 class="text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-8 relative z-10">Ringkasan Biaya</h4>
                        <div class="space-y-4 relative z-10">
                            <div class="flex justify-between text-indigo-100 text-sm font-medium">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-indigo-100 text-sm font-medium">
                                <span>Biaya Layanan</span>
                                <span>Free</span>
                            </div>
                            <hr class="border-indigo-500 my-4 opacity-30">
                            <div class="flex justify-between items-end">
                                <span class="text-[10px] font-black uppercase tracking-widest text-indigo-200">Total Akhir</span>
                                <span class="text-3xl font-black italic tracking-tighter">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('customer.katalog') }}" class="block w-full text-center py-5 bg-white border border-gray-100 rounded-[2rem] font-black text-[10px] uppercase tracking-[0.2em] text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition shadow-sm italic">
                        Kembali Berbelanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>