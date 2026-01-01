<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-black text-gray-800 mb-8 tracking-tight">Keranjang Belanja</h2>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    @forelse($cartItems as $item)
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between">
                            <div class="flex items-center space-x-6">
                                <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-2xl border">
                                
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">{{ $item->product->name }}</h3>
                                    <p class="text-indigo-600 font-bold">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                    <div class="flex items-center mt-2 space-x-4">
                                        <span class="text-sm text-gray-500 font-medium">Jumlah: {{ $item->quantity }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="text-lg font-black text-gray-800 mb-2">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </p>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-bold transition">
                                        Hapus Barang
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white p-12 rounded-3xl shadow-sm border border-gray-100 text-center">
                            <div class="inline-flex p-4 bg-gray-50 rounded-full text-gray-300 mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 text-lg font-medium">Keranjangmu masih kosong nih.</p>
                            <a href="{{ route('customer.katalog') }}" class="mt-4 inline-block text-indigo-600 font-bold hover:underline">Ayo cari produk menarik!</a>
                        </div>
                    @endforelse
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 sticky top-24">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Ringkasan Belanja</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between text-gray-600 font-medium">
                                <span>Total Barang</span>
                                <span>{{ $cartItems->sum('quantity') }} Item</span>
                            </div>
                            <hr class="border-gray-50">
                            <div class="flex justify-between items-center pt-2">
                                <span class="text-lg font-bold text-gray-800">Total Harga</span>
                                <span class="text-2xl font-black text-indigo-600">
                                    @php
                                        $total = $cartItems->reduce(function($carry, $item) {
                                            return $carry + ($item->product->price * $item->quantity);
                                        }, 0);
                                    @endphp
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
<form action="{{ route('cart.checkout') }}" method="POST">
    @csrf
    <button type="submit" 
            class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black mt-8 hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
        <span>Lanjut ke Checkout</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
    </button>
</form>
                        
                        <p class="text-center text-xs text-gray-400 mt-4 italic">
                            *Harga belum termasuk ongkos kirim.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>