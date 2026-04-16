<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <a href="{{ route('alat.index') }}" class="inline-flex items-center text-gray-400 hover:text-white mb-6 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Batal Edit
            </a>

            <div class="bg-[#1e1e2d] shadow-2xl rounded-[2.5rem] border border-gray-800 p-10">
                <div class="flex items-center mb-8">
                    <div class="w-2 h-8 bg-gradient-to-b from-blue-500 to-purple-500 rounded-full mr-4"></div>
                    <h2 class="text-2xl font-bold text-white">Edit Data Alat</h2>
                </div>

                <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Nama Alat</label>
                        <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" required
                            class="w-full bg-[#2b2b3d] border-none rounded-2xl focus:ring-2 focus:ring-blue-500 text-white p-4">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Kategori</label>
                        <select name="kategori_id" required
                            class="w-full bg-[#2b2b3d] border-none rounded-2xl focus:ring-2 focus:ring-blue-500 text-white p-4">
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}" {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Status Kondisi</label>
                        <select name="status" class="w-full bg-[#2b2b3d] border-none rounded-2xl focus:ring-2 focus:ring-blue-500 text-white p-4">
                            <option value="tersedia" {{ $alat->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="dipinjam" {{ $alat->status == 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="rusak" {{ $alat->status == 'rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2 ml-1">Foto Alat</label>
                        @if($alat->foto)
                            <div class="mb-3">
                                <img src="{{ Storage::url($alat->foto) }}" class="w-28 h-28 object-cover rounded-xl border border-gray-700">
                                <p class="text-gray-500 text-xs mt-1">Foto saat ini</p>
                            </div>
                        @endif
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg"
                            class="w-full bg-[#2b2b3d] border border-gray-700 rounded-2xl focus:ring-2 focus:ring-purple-500 text-white p-4 shadow-inner file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700">
                        <p class="text-gray-500 text-xs mt-2 ml-1">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG. Maksimal 2MB.</p>
                    </div>

                    <div class="pt-6">
                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-500 hover:from-blue-500 hover:to-purple-400 text-white font-bold py-4 rounded-2xl shadow-lg transition transform hover:scale-[1.02]">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>