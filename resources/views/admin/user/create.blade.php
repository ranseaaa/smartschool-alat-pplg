<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-800 p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-white uppercase tracking-tight">Tambah <span class="text-purple-500">User Baru</span></h2>
                    <p class="text-gray-500 text-sm mt-1">Daftarkan akses baru untuk sistem SmartSchool.</p>
                </div>

                <form action="{{ route('user.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="name" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 placeholder-gray-600 shadow-inner">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Email Address</label>
                            <input type="email" name="email" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 placeholder-gray-600 shadow-inner">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Password</label>
                            <input type="password" name="password" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 shadow-inner">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2 ml-1">Role Akses</label>
                            <select name="role" required class="w-full bg-[#2b2b3d] border-none rounded-2xl text-white p-4 focus:ring-2 focus:ring-purple-500 shadow-inner">
                                <option value="peminjam">Siswa (Peminjam)</option>
                                <option value="petugas">Petugas Lab</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <a href="{{ route('user.index') }}" class="flex-1 text-center px-6 py-4 bg-gray-800 text-gray-400 rounded-2xl font-bold hover:bg-gray-700 transition uppercase text-xs tracking-widest">Batal</a>
                        <button type="submit" class="flex-1 px-6 py-4 bg-gradient-to-r from-purple-600 to-pink-500 text-white rounded-2xl font-black hover:shadow-lg hover:shadow-purple-500/30 transition transform hover:scale-[1.02] uppercase text-xs tracking-widest">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>