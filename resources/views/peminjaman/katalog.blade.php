<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- HEADER & SEARCH --}}
            <div class="flex flex-col lg:flex-row justify-between items-end mb-12 gap-8 px-4">
                <div class="flex-1">
                    <h2 class="text-4xl font-black uppercase tracking-[0.2em]">
                        KATALOG <span class="text-purple-500">ALAT</span>
                    </h2>
                    <div class="h-1 w-20 bg-purple-500 mt-2 rounded-full shadow-[0_0_15px_rgba(168,85,247,0.5)]"></div>
                </div>

                <form action="{{ route('peminjaman.katalog') }}" method="GET" class="relative w-full lg:w-2/3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari alat lab..." 
                           class="w-full bg-[#1e1e2d] border-2 border-gray-800 rounded-2xl py-4 px-6 text-sm focus:border-purple-500 focus:ring-0 text-white font-bold transition-all">
                    <button type="submit" class="absolute right-3 top-2.5 p-2 bg-purple-600 rounded-xl hover:scale-105 transition-all">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>
            </div>

            {{-- AREA KATALOG DENGAN NAVIGASI PANAH --}}
            <div class="relative group px-4">
                
                {{-- Panah Kiri --}}
                <button onclick="scrollKatalog('left')" class="absolute left-0 top-1/2 -translate-y-1/2 z-10 p-4 bg-purple-600/30 hover:bg-purple-600 text-white rounded-full backdrop-blur-md border border-purple-500/30 transition-all opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                </button>

                {{-- Kontainer Cards (Scroll Horizontal) --}}
                <div class="flex overflow-x-auto gap-8 pb-10 scroll-smooth scrollbar-hide snap-x snap-mandatory" id="scrollContainer">
                    @forelse($alats as $alat)
                        <div class="flex-none w-[320px] snap-center bg-[#1e1e2d] rounded-[2.5rem] border border-gray-800 p-8 flex flex-col justify-between hover:border-purple-500/50 hover:shadow-[0_0_40px_-10px_rgba(168,85,247,0.3)] transition-all duration-500 min-h-[350px] relative overflow-hidden group/card">
                            
                            <div>
                                <span class="bg-purple-500/10 text-purple-500 text-[9px] font-black uppercase px-4 py-1.5 rounded-full border border-purple-500/20 tracking-widest">
                                    {{ $alat->kategori->nama_kategori ?? 'PPLG Lab' }}
                                </span>
                                <h3 class="text-2xl font-black text-white uppercase mt-4 leading-tight group-hover/card:text-purple-400 transition-colors">
                                    {{ $alat->nama_alat }}
                                </h3>
                            </div>

                            <div class="mt-auto">
                                <div class="flex justify-between items-center bg-[#0f0f1a]/80 backdrop-blur-sm p-4 rounded-3xl border border-gray-800">
                                    <div class="flex flex-col">
                                        <span class="text-gray-600 text-[8px] font-black uppercase tracking-widest italic">Status Alat</span>
                                        <div class="flex items-center gap-1.5">
                                            <div class="w-2 h-2 rounded-full animate-pulse {{ $alat->status == 'tersedia' ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                            <span class="text-[10px] font-black uppercase tracking-widest {{ $alat->status == 'tersedia' ? 'text-green-500' : 'text-red-500' }}">
                                                {{ $alat->status }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    @if(Auth::user()->role == 'peminjam' && $alat->status == 'tersedia')
                                        <button type="button" 
                                                onclick="openModal('{{ $alat->id }}', '{{ $alat->nama_alat }}')" 
                                                class="p-3 bg-purple-600 hover:bg-purple-500 text-white rounded-xl shadow-lg active:scale-90 transition-all">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full py-24 text-center bg-[#1e1e2d] rounded-[3rem] border-2 border-dashed border-gray-800">
                            <p class="text-gray-600 font-black uppercase tracking-widest">Alat Tidak Ditemukan, Ran.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Panah Kanan --}}
                <button onclick="scrollKatalog('right')" class="absolute right-0 top-1/2 -translate-y-1/2 z-10 p-4 bg-purple-600/30 hover:bg-purple-600 text-white rounded-full backdrop-blur-md border border-purple-500/30 transition-all opacity-0 group-hover:opacity-100 translate-x-2 group-hover:-translate-x-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL PEMINJAMAN --}}
    @if(Auth::user()->role == 'peminjam')
    <div id="modalPinjam" class="fixed inset-0 z-[150] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 py-6">
            <div class="fixed inset-0 bg-black/90 backdrop-blur-xl" onclick="closeModal()"></div>
            <div class="relative bg-[#1e1e2d] border border-gray-800 rounded-[3rem] p-10 max-w-md w-full shadow-2xl transform transition-all border-purple-500/20">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-purple-500/30">
                        <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-white uppercase tracking-tighter">Konfirmasi Pinjam</h3>
                    <p class="text-gray-400 text-sm mt-2 leading-relaxed">
                        Kamu akan meminjam: <br>
                        <span id="namaAlatModal" class="text-purple-500 font-black text-lg italic uppercase"></span>
                    </p>
                </div>

                <form id="formPinjam" action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="alat_id" id="alatIdModal">
                    <div class="mb-8 p-6 bg-[#0f0f1a] border border-purple-500/20 rounded-2xl">
                        <label class="text-[10px] font-black uppercase text-purple-500 tracking-widest mb-2 block">Ketentuan Durasi</label>
                        <p class="text-white font-bold text-sm uppercase italic">
                            Pinjam Hari Ini <br> 
                            <span class="text-gray-500 text-[10px]">Kembali Sebelum Jam Pulang Sekolah (16:00)</span>
                        </p>
                        <input type="hidden" name="durasi" value="1">
                    </div>

                    <div class="flex gap-4">
                        <button type="button" onclick="closeModal()" class="flex-1 py-4 bg-gray-800 text-gray-400 rounded-2xl font-black uppercase text-[10px] tracking-widest">Batal</button>
                        <button type="button" id="btnPinjam" class="flex-1 py-4 bg-purple-600 text-white rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-xl shadow-purple-500/20">Gas Pinjam!</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- SCRIPT PENTING (Ditaruh di luar @if agar geser katalog jalan buat semua role) --}}
    <script>
        function scrollKatalog(direction) {
            const container = document.getElementById('scrollContainer');
            const scrollAmount = 350;
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }

        function openModal(id, nama) {
            const modal = document.getElementById('modalPinjam');
            if (modal) {
                document.getElementById('alatIdModal').value = id;
                document.getElementById('namaAlatModal').innerText = nama;
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; 
            }
        }

        function closeModal() {
            const modal = document.getElementById('modalPinjam');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto'; 
            }
        }

        // Handle pinjam button dengan AJAX + SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            const btnPinjam = document.getElementById('btnPinjam');
            const formPinjam = document.getElementById('formPinjam');

            if (btnPinjam && formPinjam) {
                btnPinjam.addEventListener('click', function(e) {
                    e.preventDefault();

                    const formData = new FormData(formPinjam);
                    
                    fetch(formPinjam.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 2500,
                                showConfirmButton: false,
                                background: '#1e1e2d',
                                color: '#fff'
                            }).then(() => {
                                closeModal();
                                location.reload(); // Refresh katalog
                            });
                        } else if (data.error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                confirmButtonColor: '#ef4444',
                                background: '#1e1e2d',
                                color: '#fff'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan. Coba lagi.',
                            background: '#1e1e2d',
                            color: '#fff'
                        });
                    });
                });
            }
        });
    </script>

    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-app-layout>