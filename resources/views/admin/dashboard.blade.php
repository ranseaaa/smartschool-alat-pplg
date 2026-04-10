<x-app-layout>
    <style>
        /* Animasi Floating Dasar (Tetap Ada) */
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .stat-card {
            animation: floating 4s ease-in-out infinite;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Biar transisinya smooth */
            cursor: pointer;
        }

        /* EFEK HOVER YANG KAMU MAU */
        .stat-card:hover {
            transform: scale(1.05) translateY(-15px) !important; /* Membesar & Naik sedikit */
            animation-play-state: paused; /* Berhenti melayang pas di-hover biar fokus */
            z-index: 20;
        }

        /* Cahaya bayangan (Glow) sesuai warna tema kartu */
        .card-delay-1:hover { box-shadow: 0 0 30px rgba(147, 51, 234, 0.4); } /* Purple Glow */
        .card-delay-2:hover { box-shadow: 0 0 30px rgba(219, 39, 119, 0.4); } /* Pink Glow */
        .card-delay-3:hover { box-shadow: 0 0 30px rgba(234, 88, 12, 0.4); } /* Orange Glow */
        .card-delay-4:hover { box-shadow: 0 0 30px rgba(37, 99, 235, 0.4); } /* Blue Glow */
        .card-delay-5:hover { box-shadow: 0 0 30px rgba(234, 179, 8, 0.4); } /* Yellow Glow */
        .card-delay-6:hover { box-shadow: 0 0 30px rgba(6, 78, 59, 0.4); } /* Emerald Glow */

        .card-delay-1 { animation-delay: 0s; }
        .card-delay-2 { animation-delay: 0.5s; }
        .card-delay-3 { animation-delay: 1s; }
        .card-delay-4 { animation-delay: 1.5s; }
        .card-delay-5 { animation-delay: 2s; }
        .card-delay-6 { animation-delay: 2.5s; }
    </style>

    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <h2 class="text-3xl font-black text-white flex items-center gap-3">
                    Wellcome Amigos, {{ Auth::user()->name }}! 👋
                </h2>
                <p class="text-gray-500 mt-1">Sistem SmartSchool siap mengelola alat PPLG hari ini.</p>
            </div>

@if(Auth::user()->role == 'admin')
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-6 mb-10">
                <div class="stat-card card-delay-1 bg-[#1e1e2d] p-8 rounded-[2rem] border border-gray-800 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-xs font-black uppercase tracking-widest">Total Alat</p>
                            <h3 class="text-4xl font-bold text-white mt-2">{{ $total_alat ?? '0' }}</h3>
                        </div>
                        <div class="bg-purple-500/20 p-3 rounded-2xl text-purple-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-purple-600 to-transparent"></div>
                </div>

                <div class="stat-card card-delay-2 bg-[#1e1e2d] p-8 rounded-[2rem] border border-gray-800 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-xs font-black uppercase tracking-widest text-pink-500">Tersedia</p>
                            <h3 class="text-4xl font-bold text-white mt-2">{{ $total_tersedia ?? '0' }}</h3>
                        </div>
                        <div class="bg-pink-500/20 p-3 rounded-2xl text-pink-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-pink-600 to-transparent"></div>
                </div>

                <div class="stat-card card-delay-3 bg-[#1e1e2d] p-8 rounded-[2rem] border border-gray-800 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-xs font-black uppercase tracking-widest text-orange-500">Alat Rusak</p>
                            <h3 class="text-4xl font-bold text-white mt-2">{{ $total_rusak ?? '0' }}</h3>
                        </div>
                        <div class="bg-orange-500/20 p-3 rounded-2xl text-orange-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-orange-600 to-transparent"></div>
                </div>

                <div class="stat-card card-delay-4 bg-[#1e1e2d] p-8 rounded-[2rem] border border-gray-800 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-xs font-black uppercase tracking-widest text-blue-500">Total User</p>
                            <h3 class="text-4xl font-bold text-white mt-2">{{ $total_user ?? '0' }}</h3>
                        </div>
                        <div class="bg-blue-500/20 p-3 rounded-2xl text-blue-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-blue-600 to-transparent"></div>
                </div>

                <div class="stat-card card-delay-5 bg-[#1e1e2d] p-8 rounded-[2rem] border border-gray-800 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-xs font-black uppercase tracking-widest text-yellow-500">Dipinjam</p>
                            <h3 class="text-4xl font-bold text-white mt-2">{{ $total_dipinjam ?? '0' }}</h3>
                        </div>
                        <div class="bg-yellow-500/20 p-3 rounded-2xl text-yellow-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-4.23 3.3a3 3 0 01-4.54 0L5 14m7 3V8"></path></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-yellow-600 to-transparent"></div>
                </div>

                <div class="stat-card card-delay-6 bg-[#1e1e2d] p-8 rounded-[2rem] border border-gray-800 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-xs font-black uppercase tracking-widest text-emerald-500">Kategori</p>
                            <h3 class="text-4xl font-bold text-white mt-2">{{ $total_kategori ?? '0' }}</h3>
                        </div>
                        <div class="bg-emerald-500/20 p-3 rounded-2xl text-emerald-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-600 to-transparent"></div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 bg-[#1e1e2d] rounded-[2.5rem] border border-gray-800 p-8 shadow-2xl">
                    <h3 class="text-xl font-bold text-white mb-6">Aktivitas Peminjaman</h3>
                    <div class="border-2 border-dashed border-gray-800 rounded-[2rem] h-64 flex items-center justify-center">
                        <p class="text-gray-600 italic text-sm">Belum ada aktivitas terbaru hari ini.</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-600 to-pink-500 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-purple-500/20">
                    <h3 class="text-xl font-bold mb-4 uppercase tracking-tighter">Pengumuman Sistem</h3>
                    <p class="text-white/80 text-sm leading-relaxed mb-8">
                        Pastikan semua peminjaman alat dikembalikan sebelum jam 15:00 WIB. Siswa yang terlambat akan otomatis tercatat di sistem laporan petugas.
                    </p>
                    <div class="flex flex-col gap-3">
                        <a href="{{ route('petugas.peminjaman') }}" class="w-full py-4 bg-white/20 backdrop-blur-md text-white border border-white/30 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-white hover:text-purple-600 transition duration-300 text-center">
                            Layanan Sirkulasi
                        </a>
                        <a href="{{ route('peminjaman.cetak') }}" target="_blank" class="w-full py-4 bg-white text-purple-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:shadow-lg hover:shadow-white/20 transition duration-300 text-center">
                            Cetak Laporan PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>