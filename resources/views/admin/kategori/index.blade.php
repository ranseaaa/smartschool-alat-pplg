<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-tight">
                    Manajemen <span class="text-purple-500">Kategori</span>
                </h2>
                <p class="text-gray-400 text-sm mt-1">
                    Tambahkan kategori alat (misal: Laptop, Kamera) sebelum input data alat.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- FORM TAMBAH KATEGORI -->
                <div class="lg:col-span-1">
                    <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2rem] border border-gray-800 p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Tambah Baru</h3>
                        <form action="{{ route('kategori.store') }}" method="POST" id="form-tambah-kategori">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-gray-400 text-sm mb-2">NAMA KATEGORI</label>
                                <input type="text" name="nama_kategori" placeholder="Contoh: Elektronik"
                                       class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                                       required>
                            </div>
                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-purple-600 to-pink-500 text-white px-4 py-2 rounded-xl font-bold text-xs tracking-widest uppercase transition transform hover:scale-105">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- TABEL DAFTAR KATEGORI -->
                <div class="lg:col-span-2">
                    <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2rem] border border-gray-800">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-gray-500 text-xs uppercase tracking-widest border-b border-gray-800">
                                        <th class="px-6 py-4">NAMA KATEGORI</th>
                                        <th class="px-6 py-4 text-center">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-300">
                                    @forelse($kategoris as $kategori)
                                    <tr class="border-b border-gray-800/50 hover:bg-[#2b2b3d]/50 transition">
                                        <td class="px-6 py-4 font-medium">{{ $kategori->nama_kategori }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-3">
                                                <!-- Icon EDIT -->
                                                <a href="{{ route('kategori.edit', $kategori->id) }}"
                                                   class="text-yellow-500 hover:text-yellow-400 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                                <!-- Icon DELETE dengan SweetAlert -->
                                                <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" class="form-delete-kategori">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-delete-kategori text-red-500 hover:text-red-400 transition">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-8 text-center text-gray-500">
                                            Belum ada kategori. Silakan tambah kategori baru.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        @if(isset($kategoris) && method_exists($kategoris, 'links'))
                        <div class="px-6 py-4 border-t border-gray-800">
                            {{ $kategoris->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert untuk konfirmasi hapus dan notifikasi -->
    <script>
        // Konfirmasi hapus kategori
        document.querySelectorAll('.btn-delete-kategori').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                let form = this.closest('form');
                Swal.fire({
                    title: 'Yakin hapus kategori?',
                    text: "Data kategori yang dihapus tidak dapat dikembalikan!",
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

    <!-- Notifikasi sukses/error dari session -->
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