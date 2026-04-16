<x-app-layout>
    <div class="py-8 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header dengan search di kanan -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                <div>
                    <h2 class="text-xl font-bold text-white uppercase tracking-tight">Katalog <span class="text-purple-500">Alat</span></h2>
                    <p class="text-gray-400 text-xs mt-1">Semua alat laboratorium PPLG (tersedia, dipinjam, rusak).</p>
                </div>
                <form method="GET" action="{{ route('peminjaman.katalog') }}" class="flex-1 sm:flex-none">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Cari nama alat atau kategori..." 
                               value="{{ request('search') }}"
                               class="w-full sm:w-64 bg-[#1e1e2d] border border-gray-700 rounded-2xl px-4 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-purple-400">
                            🔍
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grid Katalog Alat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($alats as $alat)
                <div class="group bg-[#1e1e2d] rounded-2xl border border-gray-800 overflow-hidden shadow-lg hover:border-purple-500/50 hover:shadow-[0_0_40px_-10px_rgba(168,85,247,0.3)] transition-all duration-300 hover:scale-[1.02]">
                    <!-- Foto Alat -->
                    <div class="h-48 bg-[#252537] flex items-center justify-center overflow-hidden">
                        @if($alat->foto)
                            <img src="{{ Storage::url($alat->foto) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $alat->nama_alat }}">
                        @else
                            <div class="text-gray-500 text-sm flex flex-col items-center">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>Tidak ada foto</span>
                            </div>
                        @endif
                    </div>
                    <!-- Info Alat -->
                    <div class="p-4">
                        <h3 class="text-white font-bold text-lg truncate">{{ $alat->nama_alat }}</h3>
                        <p class="text-gray-400 text-sm">Kategori: <span class="text-purple-400">{{ $alat->kategori->nama_kategori ?? '-' }}</span></p>
                        <div class="mt-3 flex items-center justify-between">
                            <!-- Badge status -->
                            <span class="inline-block px-2 py-1 rounded-md text-[10px] font-bold uppercase 
                                {{ $alat->status == 'tersedia' ? 'bg-green-500/20 text-green-400' : ($alat->status == 'dipinjam' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-red-500/20 text-red-400') }}">
                                {{ ucfirst($alat->status) }}
                            </span>
                            <!-- Tombol pinjam HANYA untuk role peminjam (siswa) -->
                            @if(Auth::user()->role == 'peminjam')
                                @if($alat->status == 'tersedia')
                                    <button onclick="pinjamAlat({{ $alat->id }})" 
                                            class="px-3 py-1 bg-purple-600 hover:bg-purple-500 rounded-lg text-xs font-semibold transition transform hover:scale-105 active:scale-95">
                                        Pinjam
                                    </button>
                                @else
                                    <button disabled class="px-3 py-1 bg-gray-600 rounded-lg text-xs font-semibold cursor-not-allowed">
                                        {{ $alat->status == 'dipinjam' ? 'Sedang Dipinjam' : 'Rusak' }}
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center text-gray-500 py-12">Tidak ada alat yang ditemukan.</div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if(method_exists($alats, 'links'))
            <div class="mt-8">
                {{ $alats->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

    <script>
        function pinjamAlat(alatId) {
            Swal.fire({
                title: 'Konfirmasi Peminjaman',
                text: "Apakah Anda yakin ingin meminjam alat ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#8b5cf6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Pinjam!',
                cancelButtonText: 'Batal',
                background: '#1e1e2d',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route("peminjaman.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ alat_id: alatId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 2000,
                                showConfirmButton: false,
                                background: '#1e1e2d',
                                color: '#fff'
                            }).then(() => window.location.reload());
                        } else if (data.error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message,
                                background: '#1e1e2d',
                                color: '#fff'
                            });
                        }
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan.',
                            background: '#1e1e2d',
                            color: '#fff'
                        });
                    });
                }
            });
        }
    </script>

    @if(session('success'))
    <script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false, background: '#1e1e2d', color: '#fff' });</script>
    @endif
    @if(session('error'))
    <script>Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', confirmButtonColor: '#d33', background: '#1e1e2d', color: '#fff' });</script>
    @endif
</x-app-layout>