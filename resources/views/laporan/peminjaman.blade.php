<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-tight">
                    <span class="text-purple-500">Laporan</span> Peminjaman Alat
                </h2>
                <p class="text-gray-400 text-sm mt-1">
                    Lihat data peminjaman & pengembalian per periode, Cetak PDF
                </p>
            </div>

            <!-- Filter Form -->
            <div class="bg-[#1e1e2d] rounded-[2.5rem] border border-gray-800 p-8 mb-8 shadow-2xl">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-300 mb-2">Periode</label>
                        <select name="periode" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="bulan_ini" {{ $periode == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="bulan_lalu" {{ $periode == 'bulan_lalu' ? 'selected' : '' }}>Bulan Kemarin</option>
                            <option value="custom" {{ $periode == 'custom' ? 'selected' : '' }}>Tanggal Custom</option>
                        </select>
                    </div>
                    <div class="md:col-span-1 flex gap-3">
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Dari</label>
                            <input type="date" name="tanggal_mulai" value="{{ $tanggal_mulai }}" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">S/D</label>
                            <input type="date" name="tanggal_selesai" value="{{ $tanggal_selesai }}" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="flex-1 py-3 px-6 bg-purple-600 hover:bg-purple-500 text-white font-bold uppercase text-sm tracking-widest rounded-xl transition">
                            Filter Data
                        </button>
                        <a href="{{ route('peminjaman.cetak', request()->query()) }}" target="_blank" class="py-3 px-6 bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-500 hover:to-pink-400 text-white font-bold uppercase text-sm tracking-widest rounded-xl transition shadow-lg hover:shadow-purple-500/25 whitespace-nowrap">
                            <svg class="w-4 h-4 inline -ml-1 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Cetak PDF
                        </a>
                    </div>
                </form>
                <p class="text-xs text-gray-500 mt-4 italic">Periode saat ini: <span class="font-bold text-purple-400">{{ $periodeLabel }}</span></p>
            </div>

            <!-- Stats Summary -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-[#2b2b3d]/50 p-6 rounded-2xl border border-gray-700 hover:bg-[#2b2b3d] transition">
                    <p class="text-gray-500 text-xs uppercase tracking-widest font-black mb-1">Total</p>
                    <p class="text-2xl font-black text-white">{{ $peminjaman->total() }}</p>
                </div>
                <div class="bg-green-500/10 p-6 rounded-2xl border border-green-500/30 hover:bg-green-500/20 transition">
                    <p class="text-green-400 text-xs uppercase tracking-widest font-black mb-1">Dipinjam</p>
                    <p class="text-2xl font-black text-green-400">{{ $stats['pinjam'] ?? 0 }}</p>
                </div>
                <div class="bg-purple-500/10 p-6 rounded-2xl border border-purple-500/30 hover:bg-purple-500/20 transition">
                    <p class="text-purple-400 text-xs uppercase tracking-widest font-black mb-1">Dikembalikan</p>
                    <p class="text-2xl font-black text-purple-400">{{ $stats['kembali'] ?? 0 }}</p>
                </div>
                <div class="bg-gray-500/10 p-6 rounded-2xl border border-gray-500/30 hover:bg-gray-500/20 transition">
                    <p class="text-gray-400 text-xs uppercase tracking-widest font-black mb-1">Selesai</p>
                    <p class="text-2xl font-black text-gray-400">{{ $stats['selesai'] ?? 0 }}</p>
                </div>
            </div>

            <!-- Data Table -->
            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-800 p-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-gray-500 text-xs uppercase tracking-widest">
                                <th class="px-6 py-4">NO</th>
                                <th class="px-6 py-4">PEMINJAM</th>
                                <th class="px-6 py-4">NAMA ALAT</th>
                                <th class="px-6 py-4">TGL PINJAM</th>
                                <th class="px-6 py-4">TGL KEMBALI</th>
                                <th class="px-6 py-4">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300">
                            @forelse($peminjaman as $index => $pinjam)
                            <tr class="bg-[#2b2b3d]/50 hover:bg-[#2b2b3d] transition">
                                <td class="px-6 py-4">{{ $peminjaman->firstItem() + $index }}</td>
                                <td class="px-6 py-4 font-bold">
                                    {{ $pinjam->user->name ?? 'Tidak diketahui' }}<br>
                                    <span class="text-xs text-gray-500">{{ $pinjam->user->role ?? 'peminjam' }}</span>
                                </td>
                                <td class="px-6 py-4">{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    {{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusMap = [
                                            'pending'   => ['label' => 'Menunggu', 'class' => 'bg-yellow-500/20 text-yellow-400'],
                                            'pinjam'    => ['label' => 'Dipinjam', 'class' => 'bg-green-500/20 text-green-400'],
                                            'kembali'   => ['label' => 'Dikembalikan', 'class' => 'bg-purple-500/20 text-purple-400'],
                                            'selesai'   => ['label' => 'Selesai', 'class' => 'bg-gray-500/20 text-gray-400'],
                                            'ditolak'   => ['label' => 'Ditolak', 'class' => 'bg-red-500/20 text-red-400'],
                                        ];
                                        $status = $pinjam->status_peminjaman ?? 'pending';
                                        $badge = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'bg-gray-500/20 text-gray-400'];
                                    @endphp
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">Tidak ada data peminjaman untuk periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($peminjaman, 'links'))
                <div class="mt-6">
                    {{ $peminjaman->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
