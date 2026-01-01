<x-app-layout>
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen bg-gray-50">
        
        @if(session('success'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-init="setTimeout(() => show = false, 3000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform translate-y-[-20px]"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform translate-y-[-20px]"
                 class="fixed top-5 right-5 z-50 flex items-center p-4 w-full max-w-xs text-gray-800 bg-white rounded-2xl shadow-2xl border border-green-100" 
                 role="alert">
                <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-green-500 bg-green-50 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div class="ml-3 text-sm font-bold">
                    <p class="text-gray-900 leading-none mb-1">Berhasil!</p>
                    <p class="text-gray-500 font-medium text-xs">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="ml-auto text-gray-400 hover:text-gray-900">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <main class="flex-1 p-6 md:p-10">
            <div class="max-w-7xl mx-auto">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div class="text-left">
                        <h2 class="text-4xl font-black text-gray-800 tracking-tight italic uppercase">Luxe Katalog</h2>
                        <p class="text-gray-500 mt-2 font-medium">Temukan koleksi eksklusif hanya untuk Anda.</p>
                    </div>
                    <a href="{{ route('cart.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-gray-100 rounded-2xl shadow-sm text-indigo-600 font-bold hover:bg-indigo-50 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        Keranjang Saya
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($products as $product)
                    <div class="group bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <div class="relative overflow-hidden">
                            <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-700" alt="{{ $product->name }}">
                            <div class="absolute top-4 left-4">
                                <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest text-indigo-600 shadow-sm">
                                    {{ $product->category->name ?? 'New' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 text-left">
                            <h3 class="font-bold text-gray-800 text-lg truncate group-hover:text-indigo-600 transition">{{ $product->name }}</h3>
                            <div class="flex items-baseline gap-1 mt-1">
                                <p class="text-2xl font-black text-gray-900 tracking-tighter">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            
                            <div class="mt-6 flex gap-2">
                                <a href="{{ route('customer.product.detail', $product->slug) }}" 
                                   class="flex-1 flex items-center justify-center py-3 bg-gray-50 text-gray-500 rounded-2xl font-bold hover:bg-gray-100 transition text-xs uppercase tracking-wider">
                                    Detail
                                </a>
                                
                                <form action="{{ route('cart.add', $product->id) }}" 
                                      method="POST" 
                                      class="flex-1" 
                                      x-data="{ loading: false }" 
                                      @submit="loading = true">
                                    @csrf
                                    <button :disabled="loading" 
                                            class="w-full py-3 bg-indigo-600 text-white rounded-2xl font-black hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition text-xs uppercase tracking-wider disabled:opacity-50">
                                        <span x-show="!loading">+ Cart</span>
                                        <span x-show="loading" class="flex items-center justify-center">
                                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-20 text-center">
                        <p class="text-gray-400 font-bold italic">Maaf, saat ini belum ada produk yang tersedia.</p>
                    </div>
                    @endforelse
                </div>

                
            </div>
        </main>
    </div>
</x-app-layout>