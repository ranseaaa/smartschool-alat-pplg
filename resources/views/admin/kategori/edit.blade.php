<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2rem] border border-gray-800 p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-white uppercase tracking-tight">
                        Edit <span class="text-purple-500">Kategori</span>
                    </h2>
                    <a href="{{ route('kategori.index') }}" 
                       class="text-gray-400 hover:text-purple-400 transition">
                        ← Kembali
                    </a>
                </div>

                <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-6">
                        <label class="block text-gray-400 text-sm mb-2">NAMA KATEGORI</label>
                        <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-2 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                        @error('nama_kategori')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('kategori.index') }}" 
                           class="px-4 py-2 rounded-xl bg-gray-700 text-white hover:bg-gray-600 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-pink-500 text-white font-bold text-xs tracking-widest uppercase transition transform hover:scale-105">
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>