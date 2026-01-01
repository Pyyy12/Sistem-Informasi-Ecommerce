<x-app-layout>
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen bg-gray-100">
        
        <div x-show="sidebarOpen" 
             class="fixed inset-0 z-40 bg-black/50 md:hidden" 
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:flex md:flex-col">
            <div class="p-6 flex items-center justify-between">
                <span class="text-2xl font-black text-indigo-600 tracking-tighter">LUXESHOP</span>
                <button @click="sidebarOpen = false" class="md:hidden text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center p-3 {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">
                    Kelola Kategori
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center p-3 {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">
                    Kelola Produk
                </a>
                <a href="{{ route('admin.orders') }}" class="flex items-center p-3 {{ request()->routeIs('admin.orders') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">
                    Pesanan Masuk
                </a>
                <hr class="border-gray-100 my-4">
                
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b h-16 flex items-center justify-between px-4 md:px-10 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-lg text-gray-600 bg-gray-50 hover:bg-indigo-50 hover:text-indigo-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-xl md:text-2xl font-black text-gray-800">Manajemen Produk</h1>
                </div>
                <a href="{{ route('products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
                    + <span class="hidden sm:inline">Tambah Produk</span>
                </a>
            </header>

            <main class="p-4 md:p-10">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold rounded-r-xl shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4 md:hidden">
                    @forelse($products as $product)
                        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
                            <div class="flex items-center gap-4 mb-4">
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 object-cover rounded-2xl border border-gray-100">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-800 truncate text-lg">{{ $product->name }}</h4>
                                    <span class="inline-block bg-indigo-50 text-indigo-600 text-[10px] px-2 py-1 rounded-lg font-black uppercase">
                                        {{ $product->category->name ?? 'Umum' }}
                                    </span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 bg-gray-50 p-4 rounded-2xl mb-4">
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Harga</p>
                                    <p class="text-sm font-black text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase">Stok</p>
                                    <p class="text-sm font-bold {{ $product->stock <= 5 ? 'text-red-500' : 'text-gray-700' }}">{{ $product->stock }} Pcs</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="flex-1 text-center py-3 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold hover:bg-blue-100 transition">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus produk?')">
                                    @csrf @method('DELETE')
                                    <button class="w-full py-3 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white p-10 rounded-3xl text-center text-gray-400 font-medium border border-dashed">
                            Belum ada produk.
                        </div>
                    @endforelse
                </div>

                <div class="hidden md:block bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-400 tracking-widest border-b border-gray-100">
                            <tr>
                                <th class="p-6">Produk</th>
                                <th class="p-6">Harga</th>
                                <th class="p-6 text-center">Stok</th>
                                <th class="p-6">Kategori</th>
                                <th class="p-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($products as $product)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover rounded-xl border border-gray-100">
                                            <span class="font-bold text-gray-800">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td class="p-6 font-black text-indigo-600 italic">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="p-6 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $product->stock <= 5 ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $product->stock }} Pcs
                                        </span>
                                    </td>
                                    <td class="p-6 text-xs text-gray-400 font-bold uppercase">{{ $product->category->name ?? 'Umum' }}</td>
                                    <td class="p-6">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('products.edit', $product->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf @method('DELETE')
                                                <button class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition" title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </main>
        </div>
    </div>
</x-app-layout>