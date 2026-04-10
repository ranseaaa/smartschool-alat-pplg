<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login | SmartSchool PPLG</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#0f0f1a] relative overflow-hidden">
            
            <div class="absolute top-0 -left-20 w-96 h-96 bg-purple-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 -right-20 w-96 h-96 bg-pink-600/20 rounded-full blur-[120px]"></div>

            <div class="z-10 w-full sm:max-w-md mt-6 px-10 py-12 bg-[#1e1e2d]/50 backdrop-blur-xl border border-gray-800 shadow-2xl overflow-hidden sm:rounded-[3rem]">
                <div class="flex flex-col items-center mb-8">
                    <h1 class="text-3xl font-black text-white tracking-widest uppercase">Smart<span class="text-purple-500">School</span></h1>
                    <p class="text-gray-400 text-sm mt-2">PPLG Inventory Management System</p>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>