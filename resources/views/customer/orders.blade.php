<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-left">
            
            <div class="mb-10">
                <h2 class="text-4xl font-black text-gray-800 tracking-tight italic uppercase">Pesanan Saya</h2>
                <p class="text-gray-500 mt-2 font-medium">Pantau status pengiriman dan riwayat belanja Anda.</p>
            </div>

            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-8 p-4 bg-indigo-600 text-white rounded-3xl shadow-xl shadow-indigo-100 flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="opacity-50 hover:opacity-100 uppercase text-[10px] font-black">Tutup</button>
                </div>
            @endif

            <div class="space-y-6">
                @forelse($orders as $order)
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition duration-300">
                        <div class="p-6 md:p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-50">
                            <div class="text-left">
                                <p class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em] mb-1">{{ $order->invoice_number }}</p>
                                <h3 class="text-xl font-black text-gray-800 italic">{{ $order->created_at->format('d F Y, H:i') }}</h3>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm
                                    {{ $order->status == 'pending' ? 'bg-yellow-50 text-yellow-600' : 
                                       ($order->status == 'processing' ? 'bg-blue-50 text-blue-600' : 'bg-green-50 text-green-600') }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 md:p-8 bg-gray-50/50">
                            <div class="space-y-4">
                                @foreach($order->orderItems as $item)
                                    <div class="flex items-center gap-4">
                                        <img src="{{ asset('storage/'.$item->product->image) }}" class="w-14 h-14 object-cover rounded-2xl border border-white shadow-sm">
                                        <div class="flex-1 min-w-0">
                                            <p class="font-bold text-gray-800 truncate text-sm">{{ $item->product->name }}</p>
                                            <p class="text-xs text-gray-400 font-bold uppercase">{{ $item->quantity }} x Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="p-6 md:p-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                            <div>
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Total Pembayaran</p>
                                <p class="text-2xl font-black text-gray-900 tracking-tighter italic">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex gap-2 w-full sm:w-auto">
                                <a href="{{ route('customer.orders.detail', $order->id) }}" 
                                   class="flex-1 md:flex-none text-center px-6 py-3 bg-gray-100 text-gray-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-gray-200 transition">
                                    Detail
                                </a>
                                @if($order->status == 'pending')
                                    <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')"
                                          class="flex-1 md:flex-none">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="w-full px-6 py-3 bg-red-50 text-red-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-red-100 transition">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-20 rounded-[3rem] text-center shadow-sm border border-gray-100">
                        <div class="inline-flex p-6 bg-indigo-50 rounded-[2rem] text-indigo-400 mb-6">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-gray-800 italic uppercase">Belum Ada Transaksi</h3>
                        <p class="text-gray-400 mt-2 font-medium">Anda belum melakukan pembelian apa pun.</p>
                        <a href="{{ route('customer.katalog') }}" class="mt-8 inline-block px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black uppercase text-xs tracking-widest shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition">
                            Mulai Belanja
                        </a>
                    </div>
                @endforelse
            </div>
            
        </div>
    </div>
</x-app-layout>