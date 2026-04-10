<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="mb-4">
        <a href="/" class="inline-flex items-center text-xs text-gray-500 hover:text-purple-400 transition uppercase tracking-widest font-bold">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>
    </div>
    <div>
            <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Email</label>
            <input type="email" name="email" :value="old('email')" required autofocus 
                class="w-full bg-[#2b2b3d] border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Password</label>
            <input type="password" name="password" required autocomplete="current-password"
                class="w-full bg-[#2b2b3d] border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-lg border-none bg-[#2b2b3d] text-purple-600 focus:ring-purple-500" name="remember">
                <span class="ms-2 text-sm text-gray-400">Ingat saya</span>
            </label>
        </div>

        <div class="flex flex-col gap-4">
            <button class="w-full bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-500 hover:to-pink-400 text-white font-bold py-4 rounded-2xl shadow-lg shadow-purple-500/20 transition transform hover:scale-[1.02] active:scale-95">
                Log In
            </button>
            <p class="text-center text-sm text-gray-500 mt-2">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-purple-400 hover:text-pink-400 font-bold transition">
                    Daftar Sekarang
                </a>
            </p>
            @if (Route::has('password.request'))
                <a class="text-center text-sm text-gray-500 hover:text-white transition" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>
    </form>
</x-guest-layout>