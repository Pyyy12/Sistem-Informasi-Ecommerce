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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="flex items-center p-3 {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">Kelola Kategori</a>
                <a href="{{ route('products.index') }}" class="flex items-center p-3 {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">Kelola Produk</a>
                <a href="{{ route('admin.orders') }}" class="flex items-center p-3 {{ request()->routeIs('admin.orders') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-2xl font-bold transition">Pesanan Masuk</a>
                <hr class="border-gray-100 my-4">
                
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b h-16 flex items-center justify-between px-4 md:px-10 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-lg text-gray-600 bg-gray-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-xl md:text-2xl font-black text-gray-800">Tambah Kategori</h1>
                </div>
            </header>

            <main class="p-4 md:p-10 text-left">
                <div class="max-w-2xl mx-auto">
                    <div class="mb-8 flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight">Kategori Baru</h2>
                            <p class="text-sm text-gray-500">Buat kelompok produk baru Anda.</p>
                        </div>
                        <a href="{{ route('categories.index') }}" class="text-sm font-bold text-indigo-600 hover:underline transition">← Kembali</a>
                    </div>

                    <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100">
                        <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
                            @csrf
                            
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama Kategori</label>
                                <input type="text" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       class="w-full rounded-2xl border-gray-200 focus:ring-indigo-500 focus:border-indigo-500 p-4 font-medium shadow-sm" 
                                       placeholder="Contoh: Elektronik, Fashion, dll" 
                                       required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-indigo-50 p-4 rounded-2xl">
                                <p class="text-[11px] text-indigo-600 font-bold leading-relaxed">
                                    <span class="uppercase tracking-wider">Catatan:</span> Slug (URL ramah mesin pencari) akan dihasilkan secara otomatis oleh sistem berdasarkan nama yang Anda masukkan.
                                </p>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black text-lg shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition transform active:scale-95 duration-150">
                                Simpan Kategori
                            </button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>