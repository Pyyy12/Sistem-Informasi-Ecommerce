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
            <div class="p-6 flex items-center justify-between text-left">
                <span class="text-2xl font-black text-indigo-600 tracking-tighter">LUXESHOP</span>
                <button @click="sidebarOpen = false" class="md:hidden text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto text-left">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition"> Dashboard </a>
                <a href="{{ route('categories.index') }}" class="flex items-center p-3 {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition"> Kelola Kategori </a>
                <a href="{{ route('products.index') }}" class="flex items-center p-3 {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition"> Kelola Produk </a>
                <a href="{{ route('admin.orders') }}" class="flex items-center p-3 {{ request()->routeIs('admin.orders') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition"> Pesanan Masuk </a>
                <hr class="border-gray-100 my-4">
                
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b h-16 flex items-center justify-between px-4 md:px-10 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-lg text-gray-600 bg-gray-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-xl md:text-2xl font-black text-gray-800">Daftar Kategori</h1>
                </div>
                <a href="{{ route('categories.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
                    + <span class="hidden sm:inline">Kategori Baru</span>
                </a>
            </header>

            <main class="p-4 md:p-10 text-left">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold rounded-r-xl shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4 md:hidden">
                    @forelse($categories as $category)
                        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
                            <div class="flex justify-between items-start mb-4">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-gray-800 text-lg truncate">{{ $category->name }}</h4>
                                    <p class="text-xs text-gray-400 font-medium">Slug: {{ $category->slug }}</p>
                                </div>
                                <span class="bg-indigo-50 text-indigo-600 text-[10px] px-3 py-1 rounded-full font-black">
                                    {{ $category->products_count ?? 0 }} Produk
                                </span>
                            </div>
                            <div class="flex gap-2 pt-2 border-t border-gray-50">
                                <a href="{{ route('categories.edit', $category->id) }}" class="flex-1 text-center py-3 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold">Edit</a>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-full py-3 bg-red-50 text-red-600 rounded-xl text-xs font-bold">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white p-10 rounded-3xl text-center text-gray-400 font-medium border border-dashed"> Belum ada kategori. </div>
                    @endforelse
                </div>

                <div class="hidden md:block bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-400 tracking-widest border-b border-gray-100">
                            <tr>
                                <th class="p-6">Nama Kategori</th>
                                <th class="p-6">Slug</th>
                                <th class="p-6 text-center">Jumlah Produk</th>
                                <th class="p-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($categories as $category)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-6 font-bold text-gray-800">{{ $category->name }}</td>
                                    <td class="p-6 text-gray-500 italic text-sm">{{ $category->slug }}</td>
                                    <td class="p-6 text-center">
                                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">
                                            {{ $category->products_count ?? 0 }} Item
                                        </span>
                                    </td>
                                    <td class="p-6">
                                        <div class="flex justify-center gap-3">
                                            <a href="{{ route('categories.edit', $category->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition"> Edit </a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf @method('DELETE')
                                                <button class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition"> Hapus </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>