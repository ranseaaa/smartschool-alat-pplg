<x-guest-layout>
    <div class="space-y-8">
        <div class="mb-4">
            <a href="/" class="inline-flex items-center text-xs text-gray-500 hover:text-purple-400 transition uppercase tracking-widest font-bold">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    class="w-full bg-[#2b2b3d]/50 border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    class="w-full bg-[#2b2b3d]/50 border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Nomor WhatsApp (baru) -->
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Nomor WhatsApp</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" placeholder="08xxxxxxxxxx atau +62xxxxxxxxxx"
                    class="w-full bg-[#2b2b3d]/50 border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
                <p class="text-gray-500 text-xs mt-1 ml-1">Diperlukan untuk notifikasi denda via WhatsApp.</p>
                <x-input-error :messages="$errors->get('no_wa')" class="mt-2" />
            </div>

            <!-- Password & Konfirmasi Password -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Password</label>
                    <input type="password" name="password" required autocomplete="new-password"
                        class="w-full bg-[#2b2b3d]/50 border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full bg-[#2b2b3d]/50 border-none rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 placeholder-gray-600 shadow-inner">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <!-- Tombol Register -->
            <div class="flex flex-col gap-5 pt-4 items-center">
                <button type="submit" 
                    class="w-full bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-500 hover:to-pink-400 text-white font-black py-4 rounded-2xl shadow-lg shadow-purple-500/20 transition transform hover:scale-[1.02] active:scale-95 text-sm uppercase tracking-widest">
                    REGISTER
                </button>
                
                <p class="text-sm text-gray-500 font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-purple-400 hover:text-pink-400 font-bold transition ml-1">
                        Log In Disini
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>