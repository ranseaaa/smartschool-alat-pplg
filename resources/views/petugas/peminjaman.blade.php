<x-app-layout>
    <div class="py-8 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h2 class="text-xl font-bold text-white uppercase tracking-tight">Persetujuan <span class="text-purple-500">Peminjaman</span></h2>
                    <p class="text-gray-400 text-sm">Daftar siswa yang mengajukan / meminjam alat lab PPLG</p>
                </div>
                <form method="GET" class="flex">
                    <input type="text" name="search" placeholder="Cari peminjam atau alat..." value="{{ request('search') }}" class="bg-[#2b2b3d] border border-gray-700 rounded-l-xl px-4 py-2 text-sm text-white focus:ring-1 focus:ring-purple-500">
                    <button type="submit" class="bg-purple-600 px-4 rounded-r-xl text-sm">🔍 Cari</button>
                </form>
            </div>

            <!-- Tabel -->
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-800 bg-[#252537]">
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">NO</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">PEMINJAM</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ALAT</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">TGL PINJAM</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">BATAS KEMBALI</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">TGL KEMBALI</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">STATUS</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">DENDA</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">KONDISI</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">STATUS BAYAR</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">METODE</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">BUKTI</th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            @forelse($peminjaman as $index => $pinjam)
                            @php
                                $status = $pinjam->status_peminjaman ?? 'pending';
                                $statusLabel = match($status) {
                                    'pending' => 'Menunggu',
                                    'disetujui' => 'Disetujui',
                                    'pinjam' => 'Dipinjam',
                                    'ditolak' => 'Ditolak',
                                    'kembali' => 'Dikembalikan',
                                    'selesai' => 'Selesai',
                                    default => ucfirst($status)
                                };
                                $statusClass = match($status) {
                                    'pending' => 'bg-yellow-500/20 text-yellow-400',
                                    'disetujui' => 'bg-blue-500/20 text-blue-400',
                                    'pinjam' => 'bg-green-500/20 text-green-400',
                                    'ditolak' => 'bg-red-500/20 text-red-400',
                                    'kembali' => 'bg-purple-500/20 text-purple-400',
                                    'selesai' => 'bg-gray-500/20 text-gray-400',
                                    default => 'bg-gray-500/20 text-gray-400',
                                };
                                $statusBayar = $pinjam->status_pembayaran ?? 'belum';
                                $paymentStatus = $pinjam->payment_status ?? 'pending';
                                $denda = $pinjam->denda ?? 0;
                                $bukti = $pinjam->bukti_pembayaran;
                            @endphp
                            <tr class="hover:bg-[#2b2b3d] transition duration-150">
                                <td class="px-5 py-3 text-gray-300">{{ $peminjaman->firstItem() + $index }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-medium text-white">{{ $pinjam->user->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ ucfirst($pinjam->user->role ?? '') }}</div>
                                </td>
                                <td class="px-5 py-3 text-gray-300">{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ $pinjam->tgl_harus_kembali ? \Carbon\Carbon::parse($pinjam->tgl_harus_kembali)->format('d/m/Y') : '-' }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d/m/Y H:i') : '-' }}</td>
                                <td class="px-5 py-3"><span class="inline-block px-2 py-1 rounded-md text-xs font-bold uppercase {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td class="px-5 py-3">@if($denda > 0)<span class="text-red-400 font-semibold">Rp {{ number_format($denda,0,',','.') }}</span>@else<span class="text-gray-500">-</span>@endif</span></td>
                                <td class="px-5 py-3">@if($pinjam->kondisi_kembali)<span class="px-2 py-0.5 rounded text-xs font-semibold {{ $pinjam->kondisi_kembali == 'baik' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">{{ ucfirst($pinjam->kondisi_kembali) }}</span>@else<span class="text-gray-500">-</span>@endif</span></td>
                                <td class="px-5 py-3">
                                    @if($denda > 0)
                                        <span class="inline-block px-2 py-1 rounded-md text-xs font-bold uppercase {{ $statusBayar == 'lunas' ? 'bg-green-500/20 text-green-400' : 'bg-orange-500/20 text-orange-400' }}">
                                            {{ $statusBayar == 'lunas' ? 'Lunas' : 'Belum' }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-gray-300 text-xs">{{ $pinjam->metode_pembayaran ? strtoupper($pinjam->metode_pembayaran) : '-' }}</td>
                                <td class="px-5 py-3 text-center">
                                    @if($bukti)
                                        <button onclick="lihatBukti('{{ Storage::url($bukti) }}')" class="text-blue-400 hover:text-blue-300 transition" title="Lihat Bukti">📷</button>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center relative">
                                    <!-- Dropdown trigger -->
                                    <div class="dropdown relative inline-block">
                                        <button type="button" class="dropdown-btn text-gray-400 hover:text-white focus:outline-none transition px-2 py-1 rounded-md hover:bg-gray-700">
                                            ▼
                                        </button>
                                        <div class="dropdown-menu hidden absolute right-0 mt-2 w-44 bg-[#2b2b3d] border border-gray-700 rounded-lg shadow-lg z-10">
                                            <ul class="py-1 text-sm">
                                                @if($status == 'pending')
                                                    <li>
                                                        <form action="{{ route('peminjaman.approve', $pinjam->id) }}" method="POST" class="form-approve">
                                                            @csrf
                                                            <button type="submit" class="block w-full text-left px-4 py-2 text-green-400 hover:bg-gray-700 transition">✅ Setujui</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('peminjaman.reject', $pinjam->id) }}" method="POST" class="form-reject">
                                                            @csrf
                                                            <button type="submit" class="block w-full text-left px-4 py-2 text-red-400 hover:bg-gray-700 transition">❌ Tolak</button>
                                                        </form>
                                                    </li>
                                                @elseif(in_array($status, ['pinjam', 'kembali']))
                                                    <li>
                                                        <a href="{{ route('peminjaman.formSelesaikan', $pinjam->id) }}" class="block w-full text-left px-4 py-2 text-blue-400 hover:bg-gray-700 transition">✅ Selesai</a>
                                                    </li>
                                                @endif

                                                @if($denda > 0 && $statusBayar == 'belum')
                                                    @if($paymentStatus == 'pending')
                                                        <li>
                                                            <button onclick="lihatBukti('{{ Storage::url($bukti) }}')" class="block w-full text-left px-4 py-2 text-blue-400 hover:bg-gray-700 transition">📷 Lihat Bukti</button>
                                                        </li>
                                                        <li>
                                                            <form action="{{ route('peminjaman.konfirmasi', $pinjam->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="block w-full text-left px-4 py-2 text-green-400 hover:bg-gray-700 transition">✅ Konfirmasi Bayar</button>
                                                            </form>
                                                        </li>
                                                    @else
                                                        <li>
                                                            <form action="{{ route('peminjaman.konfirmasi', $pinjam->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="block w-full text-left px-4 py-2 text-green-400 hover:bg-gray-700 transition">✅ Konfirmasi Bayar</button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <button type="button" class="btn-kirim-wa block w-full text-left px-4 py-2 text-green-400 hover:bg-gray-700 transition" data-id="{{ $pinjam->id }}">
                                                            💬 Kirim WA
                                                        </button>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="13" class="px-5 py-8 text-center text-gray-500">Tidak ada data peminjaman.↩
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($peminjaman, 'links'))
                <div class="px-5 py-3 border-t border-gray-800">
                    {{ $peminjaman->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal untuk melihat bukti pembayaran -->
    <div id="modalBukti" class="fixed inset-0 z-50 hidden bg-black/90 items-center justify-center" onclick="closeModalBukti()">
        <div class="relative max-w-3xl max-h-screen p-4">
            <img id="gambarBukti" src="" class="max-w-full max-h-screen object-contain rounded-lg shadow-2xl">
            <button class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300" onclick="closeModalBukti()">&times;</button>
        </div>
    </div>

    <style>
        #modalBukti {
            backdrop-filter: blur(5px);
        }
    </style>

    <script>
        function lihatBukti(url) {
            document.getElementById('gambarBukti').src = url;
            document.getElementById('modalBukti').classList.remove('hidden');
            document.getElementById('modalBukti').classList.add('flex');
        }
        function closeModalBukti() {
            document.getElementById('modalBukti').classList.add('hidden');
            document.getElementById('modalBukti').classList.remove('flex');
        }
        // Tutup modal dengan tombol Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModalBukti();
            }
        });

        // Dropdown toggle
        document.querySelectorAll('.dropdown-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdown = this.nextElementSibling;
                dropdown.classList.toggle('hidden');
            });
        });
        // Tutup dropdown jika klik di luar
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.add('hidden');
            });
        });

        // Konfirmasi approve / reject dengan SweetAlert
        document.querySelectorAll('.form-approve, .form-reject').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                let isApprove = this.classList.contains('form-approve');
                Swal.fire({
                    title: isApprove ? 'Setujui peminjaman?' : 'Tolak peminjaman?',
                    text: isApprove ? "Alat akan dipinjamkan ke siswa." : "Pengajuan akan ditolak.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: isApprove ? '#10b981' : '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: isApprove ? 'Ya, setujui!' : 'Ya, tolak!',
                    cancelButtonText: 'Batal',
                    background: '#1e1e2d',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        // Kirim WA via AJAX dan buka tab baru
        document.querySelectorAll('.btn-kirim-wa').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                Swal.fire({
                    title: 'Kirim Notifikasi WhatsApp?',
                    text: "Pesan akan dikirim ke siswa via WhatsApp.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#25D366',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Kirim!',
                    cancelButtonText: 'Batal',
                    background: '#1e1e2d',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('{{ url("petugas/peminjaman/notifikasi-wa") }}/' + id, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({})
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => Promise.reject(err));
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.wa_link) {
                                window.open(data.wa_link, '_blank');
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Link WhatsApp dibuka di tab baru.',
                                    timer: 2000,
                                    showConfirmButton: false,
                                    background: '#1e1e2d',
                                    color: '#fff'
                                });
                            } else if (data.error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: data.error,
                                    background: '#1e1e2d',
                                    color: '#fff'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Respons tidak dikenal.',
                                    background: '#1e1e2d',
                                    color: '#fff'
                                });
                            }
                        })
                        .catch((error) => {
                            console.error('Fetch error:', error);
                            let errorMsg = error.message || 'Terjadi kesalahan.';
                            if (error.error) errorMsg = error.error;
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: errorMsg,
                                background: '#1e1e2d',
                                color: '#fff'
                            });
                        });
                    }
                });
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