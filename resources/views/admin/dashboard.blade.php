<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <aside class="hidden md:flex flex-col w-64 bg-white border-r">
    <div class="p-6">
        <span class="text-2xl font-bold text-indigo-600">ADMIN PANEL</span>
    </div>
    <nav class="flex-1 px-4 space-y-2">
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
            <header class="mb-8 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-800">Ringkasan Bisnis</h1>
                <div class="bg-white px-4 py-2 rounded-lg shadow-sm text-sm font-medium">{{ now()->format('d M Y') }}</div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Total Pendapatan</p>
                    <p class="text-3xl font-black text-gray-800 mt-2">Rp 45.200.000</p>
                    <span class="text-green-500 text-xs font-bold mt-2 inline-block">↑ 12% dari bulan lalu</span>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Produk Terjual</p>
                    <p class="text-3xl font-black text-gray-800 mt-2">1,240</p>
                    <span class="text-indigo-500 text-xs font-bold mt-2 inline-block">Konfirmasi stok diperlukan</span>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">User Aktif</p>
                    <p class="text-3xl font-black text-gray-800 mt-2">892</p>
                    <span class="text-gray-400 text-xs font-bold mt-2 inline-block">Customer terdaftar</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">
                <div class="p-6 border-b border-gray-50">
                    <h3 class="font-bold text-gray-800">Transaksi Terbaru</h3>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-bold">
                        <tr>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Total Tagihan</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 font-medium">Andi Wijaya</td>
                            <td class="p-4"><span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Diproses</span></td>
                            <td class="p-4 font-bold text-gray-700">Rp 1.250.000</td>
                            <td class="p-4 text-center">
                                <button class="text-indigo-600 hover:underline font-bold text-sm">Detail</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</x-app-layout>