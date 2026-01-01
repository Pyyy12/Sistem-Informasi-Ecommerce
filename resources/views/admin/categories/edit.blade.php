<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <aside class="hidden md:flex flex-col w-64 bg-white border-r text-left">
            <div class="p-6 text-left">
                <span class="text-2xl font-bold text-indigo-600">ADMIN PANEL</span>
            </div>
            <nav class="flex-1 px-4 space-y-2 text-left">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-bold transition">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center p-3 {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-bold transition">
                    Kelola Kategori
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center p-3 {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-bold transition">
                    Kelola Produk
                </a>
                <a href="{{ route('admin.orders') }}" class="flex items-center p-3 {{ request()->routeIs('admin.orders') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-bold transition">
                    Pesanan Masuk
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <header class="mb-8 flex justify-between items-center text-left">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Edit Kategori</h1>
                    <p class="text-gray-500 mt-1">Ubah nama kategori <strong>{{ $category->name }}</strong>.</p>
                </div>
                <a href="{{ route('categories.index') }}" class="text-sm font-bold text-gray-400 hover:text-indigo-600 transition">
                    ← Kembali ke Daftar
                </a>
            </header>

            <div class="max-w-2xl text-left">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori</label>
                            <input type="text" 
                                   name="name" 
                                   value="{{ old('name', $category->name) }}" 
                                   class="w-full rounded-2xl border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-4 shadow-sm" 
                                   required>
                            @error('name')
                                <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-indigo-50 p-4 rounded-2xl">
                            <p class="text-xs text-indigo-600 font-medium">
                                <strong>Info:</strong> Mengubah nama kategori juga akan memperbarui slug secara otomatis untuk keperluan URL.
                            </p>
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black text-lg shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition transform active:scale-95 duration-150">
                                Update Kategori
                            </button>
                            <a href="{{ route('categories.index') }}" class="flex items-center justify-center px-6 py-4 bg-gray-100 text-gray-600 rounded-2xl font-bold hover:bg-gray-200 transition">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>