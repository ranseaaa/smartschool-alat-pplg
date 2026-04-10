<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SmartSchool | PPLG Inventory</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-[#0f0f1a] text-white selection:bg-purple-500 selection:text-white">
        
        <nav class="p-6 flex justify-between items-center max-w-7xl mx-auto">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-gradient-to-tr from-purple-600 to-pink-500 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <span class="text-xl font-black tracking-tighter uppercase">Smart<span class="text-purple-500">School</span></span>
            </div>

            @if (Route::has('login'))
                <div class="space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-[#1e1e2d] border border-gray-800 rounded-xl hover:bg-gray-800 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition font-medium">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-500 rounded-xl font-bold hover:shadow-lg hover:shadow-purple-500/30 transition transform hover:scale-105 inline-block">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
        </nav>

        <main class="max-w-7xl mx-auto px-6 pt-20 pb-32 flex flex-col items-center text-center relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-purple-600/10 rounded-full blur-[120px] -z-10"></div>

            <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tight leading-tight">
                Kelola Alat Lab <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400">Jauh Lebih Mudah.</span>
            </h1>
            
            <p class="text-gray-400 text-lg md:text-xl max-w-2xl mb-10 leading-relaxed">
                Sistem inventarisasi alat PPLG SMKN 1 Ciomas. Pantau ketersediaan, kelola peminjaman, dan pantau kondisi alat secara real-time.
            </p>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('login') }}" class="px-10 py-4 bg-white text-black font-black rounded-2xl hover:bg-gray-200 transition transform hover:scale-105">
                    Mulai Sekarang
                </a>
                <div class="px-10 py-4 bg-[#1e1e2d] border border-gray-800 rounded-2xl text-gray-300 font-bold flex items-center">
                    <span class="flex h-3 w-3 mr-3">
                        <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Sistem Online
                </div>
            </div>

            <div class="mt-20 w-full max-w-5xl bg-[#1e1e2d]/50 backdrop-blur-sm border border-gray-800 p-4 rounded-[2.5rem] shadow-2xl">
                <div class="bg-[#0f0f1a] rounded-[2rem] p-8 flex items-center justify-center border border-gray-800">
                    <p class="text-gray-500 italic font-medium">✨ Visualisasi Inventaris Alat PPLG SMKN 1 Ciomas ✨</p>
                </div>
            </div>
        </main>

    </body>
</html>