<x-app-layout>
    <div class="py-8 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white uppercase tracking-tight">Laporan <span class="text-purple-500">Peminjaman Alat</span></h2>
                <p class="text-gray-400 text-sm">Lihat data peminjaman & pengembalian per periode, Cetak PDF</p>
            </div>

            <!-- Filter Periode -->
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 p-6 mb-6">
                <form method="GET" action="{{ route('laporan.peminjaman') }}" class="space-y-4">
                    <div class="flex flex-wrap gap-4 items-end">
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-gray-400 text-sm mb-1">Periode</label>
                            <select name="periode" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-1 focus:ring-purple-500">
                                <option value="bulan_ini" {{ request('periode') == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                                <option value="bulan_lalu" {{ request('periode') == 'bulan_lalu' ? 'selected' : '' }}>Bulan Lalu</option>
                                <option value="custom" {{ request('periode') == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-gray-400 text-sm mb-1">Dari</label>
                            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white">
                        </div>
                        <div class="flex-1 min-w-[150px]">
                            <label class="block text-gray-400 text-sm mb-1">S/D</label>
                            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white">
                        </div>
                        <div>
                            <button type="submit" class="bg-purple-600 hover:bg-purple-500 px-6 py-2 rounded-xl text-sm font-semibold">Filter Data</button>
                        </div>
                        <div>
                            <a href="{{ route('peminjaman.cetak', request()->query()) }}" class="bg-green-600 hover:bg-green-500 px-6 py-2 rounded-xl text-sm font-semibold inline-block">Cetak PDF</a>
                        </div>
                    </div>
                </form>
                <div class="mt-4 text-sm text-gray-400">
                    Periode saat ini: <span class="text-white font-medium">{{ $periodeLabel }}</span>
                </div>
            </div>

            <!-- Statistik Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                <!-- Total -->
                <div class="bg-purple-500/10 rounded-xl p-4 border border-purple-500/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Total</p>
                            <p class="text-2xl font-bold text-white">{{ $peminjaman->total() }}</p>
                        </div>
                        <div class="text-purple-400 text-2xl">📋</div>
                    </div>
                </div>
                <!-- Dipinjam (status 'pinjam') -->
                <div class="bg-blue-500/10 rounded-xl p-4 border border-blue-500/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Dipinjam</p>
                            <p class="text-2xl font-bold text-white">{{ $stats['pinjam'] ?? 0 }}</p>
                        </div>
                        <div class="text-blue-400 text-2xl">🔵</div>
                    </div>
                </div>
                <!-- Ditolak (status 'ditolak') -->
                <div class="bg-red-500/10 rounded-xl p-4 border border-red-500/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Ditolak</p>
                            <p class="text-2xl font-bold text-white">{{ $stats['ditolak'] ?? 0 }}</p>
                        </div>
                        <div class="text-red-400 text-2xl">❌</div>
                    </div>
                </div>
                <!-- Dikembalikan (status 'kembali') -->
                <div class="bg-yellow-500/10 rounded-xl p-4 border border-yellow-500/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Dikembalikan</p>
                            <p class="text-2xl font-bold text-white">{{ $stats['kembali'] ?? 0 }}</p>
                        </div>
                        <div class="text-yellow-400 text-2xl">🔄</div>
                    </div>
                </div>
                <!-- Selesai (status 'selesai') -->
                <div class="bg-green-500/10 rounded-xl p-4 border border-green-500/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wider">Selesai</p>
                            <p class="text-2xl font-bold text-white">{{ $stats['selesai'] ?? 0 }}</p>
                        </div>
                        <div class="text-green-400 text-2xl">✅</div>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Peminjaman -->
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-800 bg-[#252537]">
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">NO</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">PEMINJAM</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">ALAT</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">TGL PINJAM</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">TGL KEMBALI</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">STATUS</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">DENDA</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">KONDISI</th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">STATUS BAYAR</th>
                             </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            @forelse($peminjaman as $index => $pinjam)
                            <tr class="hover:bg-[#2b2b3d] transition duration-150">
                                <td class="px-5 py-3 text-gray-300">{{ $peminjaman->firstItem() + $index }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ $pinjam->user->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 text-gray-300">{{ $pinjam->tgl_kembali ? \Carbon\Carbon::parse($pinjam->tgl_kembali)->format('d/m/Y H:i') : '-' }}</td>
                                <td class="px-5 py-3">
                                    @php
                                        $statusClass = match($pinjam->status_peminjaman) {
                                            'pending' => 'bg-yellow-500/20 text-yellow-400',
                                            'disetujui' => 'bg-blue-500/20 text-blue-400',
                                            'pinjam' => 'bg-green-500/20 text-green-400',
                                            'ditolak' => 'bg-red-500/20 text-red-400',
                                            'kembali' => 'bg-purple-500/20 text-purple-400',
                                            'selesai' => 'bg-gray-500/20 text-gray-400',
                                            default => 'bg-gray-500/20 text-gray-400',
                                        };
                                    @endphp
                                    <span class="inline-block px-2 py-1 rounded-md text-xs font-bold uppercase {{ $statusClass }}">
                                        {{ ucfirst($pinjam->status_peminjaman) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-gray-300">
                                    @if($pinjam->denda > 0)
                                        Rp {{ number_format($pinjam->denda, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    @if($pinjam->kondisi_kembali)
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $pinjam->kondisi_kembali == 'baik' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                                            {{ ucfirst($pinjam->kondisi_kembali) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    @if($pinjam->denda > 0)
                                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $pinjam->status_pembayaran == 'lunas' ? 'bg-green-500/20 text-green-400' : 'bg-orange-500/20 text-orange-400' }}">
                                            {{ $pinjam->status_pembayaran == 'lunas' ? 'Lunas' : 'Belum' }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-5 py-8 text-center text-gray-500">Tidak ada data peminjaman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($peminjaman, 'links'))
                <div class="px-5 py-3 border-t border-gray-800">
                    {{ $peminjaman->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>