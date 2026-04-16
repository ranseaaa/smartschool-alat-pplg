<x-app-layout>
    <div class="py-8 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white uppercase tracking-tight">Riwayat <span class="text-purple-500">Peminjaman Saya</span></h2>
                <p class="text-gray-400 text-xs mt-1">Daftar riwayat peminjaman Anda. Gunakan tombol Kembalikan untuk melaporkan pengembalian alat.</p>
            </div>
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-800 bg-[#252537]">
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">NO</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">NAMA ALAT</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">WAKTU PINJAM</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">BATAS KEMBALI</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">WAKTU KEMBALI</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">STATUS</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">DENDA</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">KONDISI</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">STATUS BAYAR</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">METODE</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">BUKTI</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-400 uppercase tracking-wider">AKSI</th>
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
                                $paymentStatus = $pinjam->payment_status ?? null;
                                $denda = $pinjam->denda ?? 0;
                                $bukti = $pinjam->bukti_pembayaran;
                                $metode = $pinjam->metode_pembayaran;
                            @endphp
                            <tr class="hover:bg-[#2b2b3d] transition-all duration-150">
                                <td class="px-4 py-2.5 text-gray-300">{{ $peminjaman->firstItem() + $index }}</td>
                                <td class="px-4 py-2.5 font-medium text-white">{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-gray-300 text-sm">{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2.5 text-gray-300 text-sm">
                                    @if($pinjam->tgl_harus_kembali)
                                        {{ \Carbon\Carbon::parse($pinjam->tgl_harus_kembali)->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-gray-300 text-sm">{{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d/m/Y H:i') : '-' }}</td>
                                <td class="px-4 py-2.5"><span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td class="px-4 py-2.5">@if($denda > 0)<span class="text-red-400 font-semibold text-xs">Rp {{ number_format($denda,0,',','.') }}</span>@else<span class="text-gray-500 text-xs">-</span>@endif</span></td>
                                <td class="px-4 py-2.5">@if($pinjam->kondisi_kembali)<span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold {{ $pinjam->kondisi_kembali == 'baik' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">{{ ucfirst($pinjam->kondisi_kembali) }}</span>@else<span class="text-gray-500 text-xs">-</span>@endif</span></td>
                                <td class="px-4 py-2.5">@if($denda > 0)<span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $statusBayar == 'lunas' ? 'bg-green-500/20 text-green-400' : 'bg-orange-500/20 text-orange-400' }}">{{ $statusBayar == 'lunas' ? 'Lunas' : 'Belum' }}</span>@else<span class="text-gray-500 text-xs">-</span>@endif</span></td>
                                <td class="px-4 py-2.5 text-gray-300 text-xs">
                                    @if($metode)
                                        {{ strtoupper($metode) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    @if($bukti)
                                        <button onclick="lihatBukti('{{ Storage::url($bukti) }}')" class="text-blue-400 hover:text-blue-300 transition" title="Lihat Bukti">📷</button>
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <div class="flex justify-center gap-1.5 flex-wrap">
                                        @if($status == 'pinjam')
                                            <button type="button" onclick="showKembalikanModal({{ $pinjam->id }})" class="px-2 py-1 bg-yellow-600/80 hover:bg-yellow-600 rounded-md text-[10px] font-bold transition">Kembalikan</button>
                                        @endif

                                        @if($denda > 0 && $statusBayar == 'belum')
                                            @if($paymentStatus == 'pending')
                                                <span class="px-2 py-1 bg-gray-600/50 rounded-md text-[10px] text-gray-300">Menunggu Konfirmasi</span>
                                            @else
                                                <button type="button" onclick="showPaymentModal({{ $pinjam->id }}, {{ $denda }})" class="px-2 py-1 bg-purple-600/80 hover:bg-purple-600 rounded-md text-[10px] font-bold transition">Bayar Denda</button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <td><td colspan="12" class="px-4 py-8 text-center text-gray-500 text-sm">Belum ada riwayat peminjaman.↩
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($peminjaman, 'links'))<div class="px-4 py-3 border-t border-gray-800">{{ $peminjaman->links() }}</div>@endif
            </div>
        </div>
    </div>

    <!-- Modal Pengembalian Alat (Estetik) -->
    <div id="kembalikanModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="bg-gradient-to-br from-[#1e1e2d] to-[#2a2a3d] rounded-2xl p-6 w-full max-w-md border border-purple-500 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-white font-bold text-xl">Pengembalian Alat</h3>
                <button onclick="closeKembalikanModal()" class="text-gray-400 hover:text-white text-2xl">&times;</button>
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 text-sm mb-2">Pilih kondisi alat saat dikembalikan:</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 rounded-xl bg-[#2b2b3d] cursor-pointer hover:bg-[#3b3b4d] transition">
                        <input type="radio" name="kondisi" value="baik" class="w-4 h-4 text-purple-600" checked>
                        <span class="text-white font-medium">✅ Baik</span>
                        <span class="text-gray-400 text-xs ml-auto">Tidak ada kerusakan</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl bg-[#2b2b3d] cursor-pointer hover:bg-[#3b3b4d] transition">
                        <input type="radio" name="kondisi" value="rusak" class="w-4 h-4 text-purple-600">
                        <span class="text-white font-medium">⚠️ Rusak</span>
                        <span class="text-gray-400 text-xs ml-auto">Denda akan ditentukan petugas</span>
                    </label>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-gray-300 text-sm mb-2">Catatan (opsional)</label>
                <textarea id="catatan_kembali" rows="2" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-purple-500" placeholder="Contoh: tombol power longgar..."></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button onclick="closeKembalikanModal()" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-xl text-white transition">Batal</button>
                <button id="btnLaporkan" class="px-4 py-2 bg-purple-600 hover:bg-purple-500 rounded-xl text-white font-semibold transition">Ya, laporkan!</button>
            </div>
        </div>
    </div>

    <!-- Modal Pembayaran (dengan info bank & QRIS statis) -->
    <div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="bg-gradient-to-br from-[#1e1e2d] to-[#2a2a3d] rounded-2xl p-6 w-full max-w-md border border-purple-500 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-white font-bold text-xl">Bayar Denda</h3>
                <button onclick="closePaymentModal()" class="text-gray-400 hover:text-white text-2xl">&times;</button>
            </div>
            <div class="mb-4 p-3 bg-yellow-500/10 rounded-xl">
                <p class="text-gray-300">Total denda: <strong id="modalDenda" class="text-yellow-400 font-bold"></strong></p>
            </div>
            <form id="paymentForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-300 text-sm mb-2">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-purple-500" required>
                        <option value="">-- Pilih --</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS (Scan Barcode)</option>
                        <option value="cash">Cash (Bayar Langsung)</option>
                    </select>
                </div>

                <div id="infoTransfer" class="mb-4 p-4 bg-[#252537] rounded-xl border border-gray-700 hidden">
                    <p class="text-white font-semibold mb-2">🏦 Informasi Transfer Bank:</p>
                    <p class="text-gray-300 text-sm">Bank: <span class="text-purple-400">Bank Central Asia (BCA)</span></p>
                    <p class="text-gray-300 text-sm">No. Rekening: <span class="text-purple-400">1234567890</span></p>
                    <p class="text-gray-300 text-sm">Atas Nama: <span class="text-purple-400">SMART SCHOOL PPLG</span></p>
                </div>

                <div id="infoQris" class="mb-4 p-4 bg-[#252537] rounded-xl border border-gray-700 hidden">
                    <p class="text-white font-semibold mb-2">📱 Scan QRIS Berikut:</p>
                    <div class="flex justify-center mb-2">
                        <img src="{{ asset('storage/qris/qris_default.png') }}" alt="QRIS Code" class="w-40 h-40 object-contain rounded-lg border border-gray-600">
                    </div>
                    <p class="text-gray-400 text-xs text-center">Gunakan aplikasi pembayaran (OVO, Gopay, LinkAja) untuk scan QRIS.</p>
                </div>

                <div id="uploadBukti" class="mb-4 hidden">
                    <label class="block text-gray-300 text-sm mb-2">Upload Bukti Pembayaran</label>
                    <input type="file" name="bukti" accept="image/*" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white file:mr-2 file:py-1 file:px-3 file:rounded-lg file:bg-purple-600 file:text-white">
                    <p class="text-gray-500 text-xs mt-1">Upload foto/screenshot bukti transfer atau scan QRIS.</p>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closePaymentModal()" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-xl text-white transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-500 rounded-xl text-white font-semibold transition">Kirim Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lihat Bukti -->
    <div id="buktiModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-sm" onclick="closeBuktiModal()">
        <div class="relative max-w-3xl max-h-screen p-4">
            <img id="gambarBukti" src="" class="max-w-full max-h-screen object-contain rounded-lg shadow-2xl">
            <button class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300" onclick="closeBuktiModal()">&times;</button>
        </div>
    </div>

    <script>
        // Modal Pengembalian
        let currentKembalikanId = null;
        function showKembalikanModal(id) {
            currentKembalikanId = id;
            document.getElementById('kembalikanModal').classList.remove('hidden');
            document.getElementById('kembalikanModal').classList.add('flex');
        }
        function closeKembalikanModal() {
            document.getElementById('kembalikanModal').classList.add('hidden');
            document.getElementById('kembalikanModal').classList.remove('flex');
        }
        document.getElementById('btnLaporkan').addEventListener('click', function() {
            const kondisi = document.querySelector('input[name="kondisi"]:checked').value;
            const catatan = document.getElementById('catatan_kembali').value;
            fetch('{{ url("peminjaman/kembalikan") }}/' + currentKembalikanId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ kondisi: kondisi, catatan: catatan })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            })
            .catch(() => Swal.fire('Error', 'Terjadi kesalahan.', 'error'));
            closeKembalikanModal();
        });

        // Modal Pembayaran
        let currentPayId = null;
        function showPaymentModal(id, denda) {
            currentPayId = id;
            document.getElementById('modalDenda').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(denda);
            document.getElementById('paymentForm').action = '{{ url("peminjaman/pay") }}/' + id;
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
        }
        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
            document.getElementById('payment_method').value = '';
            document.getElementById('infoTransfer').classList.add('hidden');
            document.getElementById('infoQris').classList.add('hidden');
            document.getElementById('uploadBukti').classList.add('hidden');
        }

        const methodSelect = document.getElementById('payment_method');
        const infoTransfer = document.getElementById('infoTransfer');
        const infoQris = document.getElementById('infoQris');
        const uploadBukti = document.getElementById('uploadBukti');

        methodSelect.addEventListener('change', function() {
            infoTransfer.classList.add('hidden');
            infoQris.classList.add('hidden');
            uploadBukti.classList.add('hidden');
            if (this.value === 'transfer') {
                infoTransfer.classList.remove('hidden');
                uploadBukti.classList.remove('hidden');
            } else if (this.value === 'qris') {
                infoQris.classList.remove('hidden');
                uploadBukti.classList.remove('hidden');
            }
        });

        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan. Coba lagi.'
                });
            });
        });

        // Lihat Bukti
        function lihatBukti(url) {
            document.getElementById('gambarBukti').src = url;
            document.getElementById('buktiModal').classList.remove('hidden');
            document.getElementById('buktiModal').classList.add('flex');
        }
        function closeBuktiModal() {
            document.getElementById('buktiModal').classList.add('hidden');
            document.getElementById('buktiModal').classList.remove('flex');
        }
    </script>

    @if(session('success')) 
    <script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false, background: '#1e1e2d', color: '#fff' });</script>
    @endif
    @if(session('error')) 
    <script>Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', confirmButtonColor: '#d33', background: '#1e1e2d', color: '#fff' });</script>
    @endif
</x-app-layout>