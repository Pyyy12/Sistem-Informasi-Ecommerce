<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LuxeShop - Premium E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: radial-gradient(#6366f1 0.5px, transparent 0.5px), radial-gradient(#6366f1 0.5px, #f8fafc 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            opacity: 0.1;
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900 overflow-x-hidden">
    
    <div class="fixed inset-0 bg-pattern -z-10"></div>
    <div class="fixed top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-200 rounded-full blur-[120px] opacity-40 -z-10"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-200 rounded-full blur-[120px] opacity-40 -z-10"></div>

    <nav class="fixed top-0 w-full z-50 px-6 py-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center glass px-8 py-4 rounded-[2rem] shadow-xl shadow-indigo-100/20">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <span class="text-xl font-black italic tracking-tighter uppercase">LuxeShop</span>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/customer/dashboard') }}" class="text-sm font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-0.5 transition transform active:scale-95">
                            Sign In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden md:block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 hover:text-indigo-600 transition">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <main class="relative min-h-screen flex items-center pt-20">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="text-left space-y-8 order-2 lg:order-1">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 rounded-full">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-widest text-indigo-600">New Winter Collection 2025</span>
                </div>
                
                <h1 class="text-6xl md:text-8xl font-[800] tracking-tight italic leading-[0.9] uppercase text-gray-900">
                    Elevate <br> 
                    <span class="text-indigo-600">Your Style</span> <br>
                    Everyday.
                </h1>

                <p class="max-w-md text-gray-500 font-medium leading-relaxed">
                    Dapatkan koleksi fashion eksklusif dengan kualitas premium. Belanja lebih mudah, cepat, dan aman hanya di LuxeShop.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ route('customer.katalog') }}" class="px-10 py-5 bg-gray-900 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] shadow-2xl hover:bg-black transition transform hover:-translate-y-1 text-center">
                        Explore Catalog
                    </a>
                    <div class="flex items-center gap-4 px-6">
                        <div class="flex -space-x-3">
                            <img class="w-10 h-10 rounded-full border-4 border-white" src="https://i.pravatar.cc/100?u=1" alt="">
                            <img class="w-10 h-10 rounded-full border-4 border-white" src="https://i.pravatar.cc/100?u=2" alt="">
                            <img class="w-10 h-10 rounded-full border-4 border-white" src="https://i.pravatar.cc/100?u=3" alt="">
                        </div>
                        <div class="text-xs">
                            <p class="font-black text-gray-800">12k+ Happy Users</p>
                            <p class="text-gray-400 font-medium italic">Verified reviews</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative order-1 lg:order-2">
                <div class="relative z-10 w-full h-[400px] md:h-[600px] bg-indigo-100 rounded-[3rem] overflow-hidden border-[12px] border-white shadow-2xl rotate-3 hover:rotate-0 transition duration-700 group">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070&auto=format&fit=crop" 
                         class="w-full h-full object-cover scale-110 group-hover:scale-100 transition duration-700" 
                         alt="Fashion Model">
                    <div class="absolute inset-0 bg-gradient-to-t from-indigo-900/40 to-transparent"></div>
                </div>
                <div class="absolute -bottom-6 -left-6 glass p-6 rounded-[2rem] shadow-2xl z-20 animate-bounce transition duration-1000">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-gray-400 uppercase">Flash Sale</p>
                            <p class="text-xl font-black italic tracking-tighter text-gray-800">Up to 70% OFF</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="py-10 text-center text-gray-400 text-[10px] font-black uppercase tracking-widest">
        &copy; 2025 LuxeShop E-Commerce. Built for Premium Experience.
    </footer>

</body>
</html>