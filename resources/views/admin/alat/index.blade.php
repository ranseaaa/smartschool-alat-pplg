<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-tight">
                    Inventaris <span class="text-purple-500">Alat PPLG</span>
                </h2>
                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <!-- SEARCHBAR -->
                    <form method="GET" action="{{ route('alat.index') }}" class="flex-1 sm:flex-none">
                        <div class="relative">
                            <input type="text" name="search" placeholder="Cari nama alat atau kategori..." 
                                   value="{{ request('search') }}"
                                   class="w-full sm:w-64 bg-[#1e1e2d] border border-gray-700 rounded-2xl px-4 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-purple-400">
                                🔍
                            </button>
                        </div>
                    </form>
                    <a href="{{ route('alat.create') }}" 
                       class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-6 py-2 rounded-2xl font-black text-xs tracking-widest uppercase transition transform hover:scale-105 text-center">
                        + Tambah Alat
                    </a>
                </div>
            </div>

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-[#1e1e2d] rounded-2xl p-4 border border-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Total Alat</p>
                            <p class="text-2xl font-bold text-white">{{ $total_alat }}</p>
                        </div>
                        <div class="text-purple-400 text-2xl">📦</div>
                    </div>
                </div>
                <div class="bg-[#1e1e2d] rounded-2xl p-4 border border-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Tersedia</p>
                            <p class="text-2xl font-bold text-green-400">{{ $total_tersedia }}</p>
                        </div>
                        <div class="text-green-400 text-2xl">✅</div>
                    </div>
                </div>
                <div class="bg-[#1e1e2d] rounded-2xl p-4 border border-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Dipinjam</p>
                            <p class="text-2xl font-bold text-yellow-400">{{ $total_dipinjam }}</p>
                        </div>
                        <div class="text-yellow-400 text-2xl">🔵</div>
                    </div>
                </div>
                <div class="bg-[#1e1e2d] rounded-2xl p-4 border border-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Rusak</p>
                            <p class="text-2xl font-bold text-red-400">{{ $total_rusak }}</p>
                        </div>
                        <div class="text-red-400 text-2xl">⚠️</div>
                    </div>
                </div>
            </div>

            <!-- Card Tabel -->
            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-800 p-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-gray-500 text-xs uppercase tracking-widest">
                                <th class="px-6 py-4">NO</th>
                                <th class="px-6 py-4">FOTO</th>
                                <th class="px-6 py-4">ID ALAT (Kode Khusus)</th>
                                <th class="px-6 py-4">NAMA ALAT</th>
                                <th class="px-6 py-4">KATEGORI</th>
                                <th class="px-6 py-4">STATUS</th>
                                <th class="px-6 py-4 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            @forelse($alats as $index => $alat)
                            <tr class="bg-[#2b2b3d]/50 hover:bg-[#2b2b3d] transition">
                                <td class="px-6 py-4 font-bold">{{ $alats->firstItem() + $index }}</td>
                                <td class="px-6 py-4">
                                    @if($alat->foto)
                                        <img src="{{ Storage::url($alat->foto) }}" class="w-12 h-12 object-cover rounded-lg cursor-pointer hover:opacity-80 transition" onclick="showFullImage('{{ Storage::url($alat->foto) }}')">
                                    @else
                                        <div class="w-12 h-12 bg-gray-700 rounded-lg flex items-center justify-center text-gray-500 text-xs">No img</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-mono text-purple-400">{{ $alat->kode_alat ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $alat->nama_alat }}</td>
                                <td class="px-6 py-4">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusColor = match($alat->status) {
                                            'tersedia' => 'bg-green-500/20 text-green-400',
                                            'dipinjam' => 'bg-yellow-500/20 text-yellow-400',
                                            'rusak'    => 'bg-red-500/20 text-red-400',
                                            default    => 'bg-gray-500/20 text-gray-400',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $statusColor }}">
                                        {{ ucfirst($alat->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('alat.edit', $alat->id) }}" class="text-yellow-500 hover:text-yellow-400 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('alat.destroy', $alat->id) }}" method="POST" class="form-delete-alat">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-alat text-red-500 hover:text-red-400 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Tidak ada data alat.↩
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $alats->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk melihat full gambar -->
    <div id="imageModal" class="fixed inset-0 z-50 hidden bg-black/90 items-center justify-center" onclick="closeImageModal()">
        <div class="relative max-w-4xl max-h-screen p-4">
            <img id="modalImage" src="" class="max-w-full max-h-screen object-contain rounded-lg shadow-2xl">
            <button class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300" onclick="closeImageModal()">&times;</button>
        </div>
    </div>

    <style>
        #imageModal {
            backdrop-filter: blur(5px);
        }
    </style>

    <script>
        function showFullImage(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
            document.getElementById('imageModal').classList.add('flex');
        }
        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.getElementById('imageModal').classList.remove('flex');
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });

        // Konfirmasi hapus alat dengan SweetAlert
        document.querySelectorAll('.btn-delete-alat').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                let form = this.closest('form');
                Swal.fire({
                    title: 'Yakin hapus alat?',
                    text: "Data alat yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    background: '#1e1e2d',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false,
            background: '#1e1e2d',
            color: '#fff'
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33',
            background: '#1e1e2d',
            color: '#fff'
        });
    </script>
    @endif
</x-app-layout>