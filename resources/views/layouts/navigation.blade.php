<nav x-data="{ open: false }" class="bg-[#1e1e2d] border-b border-gray-800 shadow-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-black text-white tracking-tighter">
                        SMART<span class="text-purple-500">SCHOOL</span>
                    </a>
                </div>

                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex items-center">
                   <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-xs font-black uppercase tracking-widest">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->role == 'admin')
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="inline-flex items-center px-3 py-2 border border-transparent text-xs font-black uppercase tracking-widest leading-4 rounded-md text-gray-500 hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <span>Master Data</span>
                            <svg class="ms-1 w-4 h-4 transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-transition class="absolute z-50 mt-2 w-48 rounded-2xl bg-[#2b2b3d] border border-gray-700 shadow-2xl py-2">
                            
                            <x-dropdown-link :href="route('kategori.index')" class="text-[10px] font-bold uppercase tracking-wider text-gray-300 hover:bg-purple-500 hover:text-white">Data Kategori</x-dropdown-link>
                            <x-dropdown-link :href="route('alat.index')" class="text-[10px] font-bold uppercase tracking-wider text-gray-300 hover:bg-purple-500 hover:text-white">Data Alat</x-dropdown-link>
                            <x-dropdown-link :href="route('user.index')" class="text-[10px] font-bold uppercase tracking-wider text-gray-300 hover:bg-purple-500 hover:text-white">Data Pengguna</x-dropdown-link>
                        </div>
                    </div>
                    @endif

                    <x-nav-link :href="route('peminjaman.katalog')" :active="request()->routeIs('peminjaman.katalog')" class="text-xs font-black uppercase tracking-widest text-purple-500">
                        {{ __('Katalog Alat') }}
                    </x-nav-link>

                    <x-nav-link :href="Auth::user()->role == 'petugas' || Auth::user()->role == 'admin' ? route('petugas.peminjaman') : route('peminjaman.index')" 
                        :active="request()->routeIs('petugas.peminjaman') || request()->routeIs('peminjaman.index')" 
                        class="text-xs font-black uppercase tracking-widest text-purple-500">
                        {{ Auth::user()->role == 'petugas' || Auth::user()->role == 'admin' ? __('Layanan Sirkulasi') : __('Riwayat Pinjam') }}
                    </x-nav-link>

                    @if(Auth::user()->role !== 'peminjam')
                        <x-nav-link :href="route('laporan.peminjaman')" :active="request()->routeIs('laporan.peminjaman')" class="text-purple-400">
                            LAPORAN
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-xs font-black uppercase tracking-widest leading-4 rounded-md text-gray-500 bg-[#1e1e2d] hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" class="logout-btn block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100">
                            Log Out
                        </a>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>