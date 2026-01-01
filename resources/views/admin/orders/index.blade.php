<x-app-layout>
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen bg-gray-100">
        
        <div x-show="sidebarOpen" 
             class="fixed inset-0 z-40 bg-black/50 md:hidden" 
             @click="sidebarOpen = false"
             x-cloak>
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
                    <h1 class="text-xl md:text-2xl font-black text-gray-800">Pesanan Masuk</h1>
                </div>
            </header>

            <main class="p-4 md:p-10 text-left">
                <div class="grid grid-cols-1 gap-4 md:hidden">
                    @forelse($orders as $order)
                        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="font-bold text-gray-800">#ORD-{{ $order->id }}</h4>
                                    <p class="text-xs text-gray-400 font-bold uppercase">{{ $order->user->name }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase 
                                    {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-600' : 
                                       ($order->status == 'processing' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600') }}">
                                    {{ $order->status }}
                                </span>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-2xl mb-4">
                                <p class="text-[10px] text-gray-400 font-bold uppercase">Total Tagihan</p>
                                <p class="text-lg font-black text-indigo-600">Rp {{ number_format($order->total_amount ?? $order->total_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="flex-1 py-3 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-100 text-center">Detail</a>
                                
                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex-1">
                                    @csrf @method('PATCH')
                                    <button class="w-full py-3 bg-gray-100 text-gray-600 rounded-xl text-xs font-bold">Update Status</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white p-10 rounded-3xl text-center text-gray-400 font-medium border border-dashed">Belum ada pesanan masuk.</div>
                    @endforelse
                </div>

                <div class="hidden md:block bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-400 tracking-widest border-b border-gray-100">
                            <tr>
                                <th class="p-6">ID Pesanan</th>
                                <th class="p-6">Customer</th>
                                <th class="p-6 text-center">Status</th>
                                <th class="p-6">Total Harga</th>
                                <th class="p-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($orders as $order)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="p-6 font-bold text-gray-800">#ORD-{{ $order->id }}</td>
                                    <td class="p-6">
                                        <p class="font-bold text-gray-700">{{ $order->user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="p-6 text-center">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                            {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-600' : 
                                               ($order->status == 'processing' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="p-6 font-black text-indigo-600">Rp {{ number_format($order->total_amount ?? $order->total_price, 0, ',', '.') }}</td>
                                    <td class="p-6 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg font-bold text-xs hover:bg-indigo-100 transition text-center">Detail</a>
                                            
                                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button class="p-2 bg-gray-100 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-200">Proses</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            </main>
        </div>
    </div>
</x-app-layout>