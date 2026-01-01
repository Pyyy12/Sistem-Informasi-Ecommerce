<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 mb-8">
                <div class="p-8 md:p-12 text-center md:text-left flex flex-col md:flex-row items-center justify-between">
                    <div>
                        <div class="mb-4 inline-flex p-3 bg-indigo-100 rounded-2xl text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-black text-gray-800">Halo, {{ Auth::user()->name }}!</h2>
                        <p class="text-gray-500 mt-2 text-lg">Selamat datang kembali di LUXESHOP. Siap untuk belanja barang impianmu?</p>
                    </div>
                    
                    <div class="mt-8 md:mt-0">
                        <a href="{{ route('customer.katalog') }}" class="inline-flex items-center bg-indigo-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1">
                            Mulai Belanja
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('cart.index') }}" class="bg-white p-6 rounded-3xl border border-gray-100 hover:border-indigo-500 transition-all group">
                    <div class="text-indigo-600 font-bold flex items-center justify-between">
                        Keranjang Saya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <p class="text-gray-400 text-sm mt-1">Cek barang yang siap dibeli</p>
                </a>

                <a href="{{ route('customer.orders') }}" class="bg-white p-6 rounded-3xl border border-gray-100 hover:border-indigo-500 transition-all group shadow-sm hover:shadow-md">
    <div class="text-indigo-600 font-bold flex items-center justify-between">
        Riwayat Pesanan
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
    </div>
    <p class="text-gray-400 text-sm mt-1">Pantau status pengiriman dan riwayat belanja Anda.</p>
</a>
                <a href="{{ route('profile.edit') }}" class="bg-white p-6 rounded-3xl border border-gray-100 hover:border-indigo-500 transition-all group">
                    <div class="text-indigo-600 font-bold flex items-center justify-between">
                        Pengaturan Profil
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <p class="text-gray-400 text-sm mt-1">Update alamat dan informasi akun</p>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>