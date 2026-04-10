<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-tight">
                    Persetujuan <span class="text-purple-500">Peminjaman</span>
                </h2>
                <p class="text-gray-400 text-sm mt-1">
                    Daftar siswa yang sedang mengajukan alat lab PPLG
                </p>
            </div>

            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-800 p-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-gray-500 text-xs uppercase tracking-widest">
                                <th class="px-6 py-4">NO</th>
                                <th class="px-6 py-4">PEMINJAM</th>
                                <th class="px-6 py-4">NAMA ALAT</th>
                                <th class="px-6 py-4">TGL PINJAM</th>
                                <th class="px-6 py-4 text-center">WAKTU PINJAM</th>
                                <th class="px-6 py-4">TGL KEMBALI</th>
                                <th class="px-6 py-4 text-center">WAKTU KEMBALI</th>
                                <th class="px-6 py-4">STATUS</th>
                                <th class="px-6 py-4 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            @forelse($peminjaman as $index => $pinjam)
                            <tr class="bg-[#2b2b3d]/50 hover:bg-[#2b2b3d] transition">
                                <td class="px-6 py-4">{{ $peminjaman->firstItem() + $index }}</td>
                                <td class="px-6 py-4 font-bold">
                                    {{ $pinjam->user->name ?? 'Tidak diketahui' }}<br>
                                    <span class="text-xs text-gray-500">SISWA PPLG</span>
                                </td>
                                <td class="px-6 py-4">{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $pinjam->tgl_pinjam ? \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d/m/Y') : \Carbon\Carbon::parse($pinjam->created_at)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-center">{{ $pinjam->tgl_pinjam ? \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('H:i') : '-' }}</td>
                                <td class="px-6 py-4">{{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d/m/Y') : '-' }}</td>
                                <td class="px-6 py-4 text-center">{{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('H:i') : '-' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusMap = [
                                            'pending'    => ['label' => 'Menunggu', 'class' => 'bg-yellow-500/20 text-yellow-400'],
                                            'disetujui'  => ['label' => 'Disetujui', 'class' => 'bg-blue-500/20 text-blue-400'],
                                            'pinjam'     => ['label' => 'Dipinjam', 'class' => 'bg-green-500/20 text-green-400'],
                                            'ditolak'    => ['label' => 'Ditolak', 'class' => 'bg-red-500/20 text-red-400'],
                                            'kembali'    => ['label' => 'Dikembalikan', 'class' => 'bg-purple-500/20 text-purple-400'],
                                            'selesai'    => ['label' => 'Selesai', 'class' => 'bg-gray-500/20 text-gray-400'],
                                        ];
                                        $status = $pinjam->status_peminjaman ?? 'pending';
                                        $badge = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'bg-gray-500/20 text-gray-400'];
                                    @endphp
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2 flex-wrap">
                                        @if($status == 'pending')
                                            <form action="{{ route('peminjaman.approve', $pinjam->id) }}" method="POST" class="form-approve" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-green-600 hover:bg-green-500 rounded-lg text-xs font-bold transition">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('peminjaman.reject', $pinjam->id) }}" method="POST" class="form-reject" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-500 rounded-lg text-xs font-bold transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        @elseif($status == 'kembali')
                                            <form action="{{ route('peminjaman.selesaikan', $pinjam->id) }}" method="POST" class="form-selesaikan" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-xs font-bold transition">
                                                    Selesai
                                                </button>
                                            </form>
                                        @elseif(in_array($status, ['disetujui', 'pinjam']))
                                            <form action="{{ route('peminjaman.selesaikan', $pinjam->id) }}" method="POST" class="form-selesaikan" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-blue-600 hover:bg-blue-500 rounded-lg text-xs font-bold transition">
                                                    Selesai
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-500 text-xs">-</span>
                                        @endif
                                    </div>
                                </td>
                             </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-gray-500">Tidak ada data peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($peminjaman, 'links'))
                <div class="mt-6">
                    {{ $peminjaman->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- SweetAlert Konfirmasi -->
    <script>
        document.querySelectorAll('.form-approve').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Setujui peminjaman?',
                    text: "Alat akan dipinjamkan ke siswa.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, setujui!',
                    cancelButtonText: 'Batal',
                    background: '#1e1e2d',
                    color: '#fff'
                }).then((result) => { if (result.isConfirmed) form.submit(); });
            });
        });
        document.querySelectorAll('.form-reject').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Tolak peminjaman?',
                    text: "Pengajuan akan ditolak.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, tolak!',
                    cancelButtonText: 'Batal',
                    background: '#1e1e2d',
                    color: '#fff'
                }).then((result) => { if (result.isConfirmed) form.submit(); });
            });
        });
        document.querySelectorAll('.form-selesaikan').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Selesaikan peminjaman?',
                    text: "Alat akan dikembalikan ke lab.",
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, selesaikan!',
                    cancelButtonText: 'Batal',
                    background: '#1e1e2d',
                    color: '#fff'
                }).then((result) => { if (result.isConfirmed) form.submit(); });
            });
        });
    </script>

    @if(session('success'))
    <script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false, background: '#1e1e2d', color: '#fff' });</script>
    @endif
    @if(session('error'))
    <script>Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', confirmButtonColor: '#d33', background: '#1e1e2d', color: '#fff' });</script>
    @endif
</x-app-layout>