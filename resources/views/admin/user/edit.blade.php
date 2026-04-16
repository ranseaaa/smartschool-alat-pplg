<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-800 p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-white uppercase tracking-tight">Edit <span class="text-yellow-500">User</span></h2>
                    <p class="text-gray-500 text-sm mt-1">Mengubah data akun: {{ $user->name }}</p>
                </div>

                <form action="{{ route('user.update', $user->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 shadow-inner">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Email Address</label>
                            <input type="email" name="email" value="{{ $user->email }}" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 shadow-inner">
                        </div>
                    </div>

                    <!-- Tambahan: Nomor WhatsApp -->
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" value="{{ $user->no_wa }}" placeholder="08xxxxxxxxxx atau +62xxxxxxxxxx" class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 placeholder-gray-600 shadow-inner">
                        <p class="text-gray-500 text-xs mt-1 ml-1">Gunakan awalan 08 atau +62. Diperlukan untuk notifikasi WhatsApp.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Ganti Password (Opsional)</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 placeholder-gray-600 shadow-inner">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Role Akses</label>
                            <select name="role" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 shadow-inner">
                                <option value="peminjam" {{ $user->role == 'peminjam' ? 'selected' : '' }}>Siswa (Peminjam)</option>
                                <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas Lab</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <a href="{{ route('user.index') }}" class="flex-1 text-center px-6 py-4 bg-gray-800 text-gray-400 rounded-2xl font-bold hover:bg-gray-700 transition uppercase text-xs tracking-widest">Batal</a>
                        <button type="submit" class="flex-1 px-6 py-4 bg-gradient-to-r from-yellow-600 to-orange-500 text-white rounded-2xl font-black hover:shadow-lg transition transform hover:scale-[1.02] uppercase text-xs tracking-widest">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>