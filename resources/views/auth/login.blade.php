<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-br from-indigo-500 to-purple-600 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden p-8">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">LUXESHOP</h1>
                <p class="text-gray-500 mt-2">Silakan masuk ke akun Anda</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                           class="mt-1 block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" 
                           class="mt-1 block w-full px-4 py-3 rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">Lupa sandi?</a>
                    @endif
                </div>

                <div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg transform active:scale-95 transition duration-150">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-sm text-gray-500">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:underline">Daftar sekarang</a>
            </div>
        </div>
    </div>
</x-guest-layout>