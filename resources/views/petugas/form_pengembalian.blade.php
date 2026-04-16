<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e1e2d] rounded-2xl p-8 border border-gray-800">
                <h2 class="text-2xl font-bold text-white mb-6">Form Pengembalian Alat</h2>
                
                <div class="mb-6 space-y-2 text-gray-300">
                    <p><strong>Peminjam:</strong> {{ $peminjaman->user->name }}</p>
                    <p><strong>Alat:</strong> {{ $peminjaman->alat->nama_alat }}</p>
                    <p><strong>Tgl Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d/m/Y') }}</p>
                    <p><strong>Tgl Harus Kembali:</strong> 
                        @if($peminjaman->tgl_harus_kembali)
                            {{ \Carbon\Carbon::parse($peminjaman->tgl_harus_kembali)->format('d/m/Y') }}
                        @else
                            <span class="text-red-400">Tidak ditentukan</span>
                        @endif
                    </p>
                    <p><strong>Denda keterlambatan (sementara):</strong> <span class="text-yellow-400">Rp {{ number_format($dendaTelat, 0, ',', '.') }}</span></p>
                </div>

                <form action="{{ route('peminjaman.prosesSelesaikan', $peminjaman->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-400 mb-2">Kondisi Alat</label>
                        <select name="kondisi" id="kondisi" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-purple-500" required>
                            <option value="baik">Baik (tidak kena denda kerusakan)</option>
                            <option value="rusak">Rusak (denda diisi manual)</option>
                        </select>
                    </div>
                    
                    <div id="dendaManualField" class="mb-4" style="display: none;">
                        <label class="block text-gray-400 mb-2">Nominal Denda Kerusakan (Rp)</label>
                        <input type="number" name="denda_manual" id="denda_manual" value="0" min="0" step="1000" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-purple-500" placeholder="Isi nominal denda kerusakan, contoh: 5000">
                        <p class="text-gray-500 text-xs mt-1">Denda ini akan ditambahkan ke total denda (keterlambatan + kerusakan).</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-400 mb-2">Catatan (opsional)</label>
                        <textarea name="catatan" rows="3" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('petugas.peminjaman') }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-xl transition">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 rounded-xl transition">Proses Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const kondisiSelect = document.getElementById('kondisi');
        const dendaManualField = document.getElementById('dendaManualField');
        const dendaManualInput = document.getElementById('denda_manual');
        
        function toggleDendaManual() {
            if (kondisiSelect.value === 'rusak') {
                dendaManualField.style.display = 'block';
                dendaManualInput.setAttribute('required', 'required');
            } else {
                dendaManualField.style.display = 'none';
                dendaManualInput.removeAttribute('required');
                dendaManualInput.value = 0;
            }
        }
        kondisiSelect.addEventListener('change', toggleDendaManual);
        toggleDendaManual();
    </script>
</x-app-layout>