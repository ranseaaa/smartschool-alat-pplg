<x-app-layout>
    <div class="py-8 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 p-6 shadow-lg">
                <h2 class="text-xl font-bold text-white mb-4">Bayar Denda Online</h2>
                <div class="mb-4 p-3 bg-yellow-500/10 rounded-xl">
                    <p class="text-gray-300">Total denda: <strong class="text-yellow-400">Rp {{ number_format($peminjaman->denda,0,',','.') }}</strong></p>
                    <p class="text-gray-400 text-xs">Silakan pilih metode pembayaran.</p>
                </div>

                <form action="{{ route('peminjaman.prosesPay', $peminjaman->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm mb-2">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:ring-1 focus:ring-purple-500" required>
                            <option value="">-- Pilih --</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS (Scan Barcode)</option>
                            <option value="cash">Cash (Bayar Langsung ke Petugas)</option>
                        </select>
                    </div>

                    <!-- Informasi Transfer Bank (statis) -->
                    <div id="transfer_info" class="mb-4 p-4 bg-[#252537] rounded-xl border border-gray-700 hidden">
                        <p class="text-white font-semibold mb-2">Informasi Transfer Bank:</p>
                        <p class="text-gray-300 text-sm">Bank: <span class="text-purple-400">BCA</span></p>
                        <p class="text-gray-300 text-sm">No. Rekening: <span class="text-purple-400">1234567890</span></p>
                        <p class="text-gray-300 text-sm">Atas Nama: <span class="text-purple-400">SMART SCHOOL PPLG</span></p>
                        <p class="text-gray-400 text-xs mt-2">Setelah transfer, upload bukti pembayaran di bawah.</p>
                    </div>

                    <!-- Informasi QRIS (statis) -->
                    <div id="qris_info" class="mb-4 p-4 bg-[#252537] rounded-xl border border-gray-700 hidden">
                        <p class="text-white font-semibold mb-2">Scan QRIS Berikut:</p>
                        <div class="flex justify-center mb-3">
                            <img src="{{ asset('storage/qris/qris_default.png') }}" alt="QRIS Code" class="w-48 h-48 object-contain rounded-lg border border-gray-600">
                        </div>
                        <p class="text-gray-400 text-xs text-center">Gunakan aplikasi pembayaran (OVO, Gopay, LinkAja, dll) untuk scan QRIS di atas.</p>
                        <p class="text-gray-400 text-xs text-center mt-1">Setelah scan, upload bukti pembayaran di bawah.</p>
                    </div>

                    <!-- Informasi Cash -->
                    <div id="cash_info" class="mb-4 p-4 bg-[#252537] rounded-xl border border-gray-700 hidden">
                        <p class="text-white font-semibold mb-2">Bayar Tunai ke Petugas</p>
                        <p class="text-gray-300 text-sm">Silakan datang ke ruang laboratorium PPLG dan bayarkan denda langsung ke petugas.</p>
                        <p class="text-gray-400 text-xs mt-2">Petugas akan segera mengkonfirmasi pembayaran Anda.</p>
                    </div>

                    <!-- Upload Bukti (untuk transfer & qris) -->
                    <div id="upload_bukti" class="mb-4" style="display: none;">
                        <label class="block text-gray-400 text-sm mb-2">Upload Bukti Pembayaran (Foto / Screenshot)</label>
                        <input type="file" name="bukti" accept="image/jpeg,image/png,image/jpg" class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white file:mr-2 file:py-1 file:px-3 file:rounded-lg file:bg-purple-600 file:text-white">
                        <p class="text-gray-500 text-xs mt-1">Format: JPG, PNG. Maksimal 2MB.</p>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <a href="{{ route('peminjaman.index') }}" class="px-4 py-2 bg-gray-700 rounded-xl text-white">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-purple-600 rounded-xl text-white font-semibold">Kirim Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const methodSelect = document.getElementById('payment_method');
        const transferInfo = document.getElementById('transfer_info');
        const qrisInfo = document.getElementById('qris_info');
        const cashInfo = document.getElementById('cash_info');
        const uploadBukti = document.getElementById('upload_bukti');

        methodSelect.addEventListener('change', function() {
            transferInfo.classList.add('hidden');
            qrisInfo.classList.add('hidden');
            cashInfo.classList.add('hidden');
            uploadBukti.style.display = 'none';
            if (this.value === 'transfer') {
                transferInfo.classList.remove('hidden');
                uploadBukti.style.display = 'block';
            }
            if (this.value === 'qris') {
                qrisInfo.classList.remove('hidden');
                uploadBukti.style.display = 'block';
            }
            if (this.value === 'cash') {
                cashInfo.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>