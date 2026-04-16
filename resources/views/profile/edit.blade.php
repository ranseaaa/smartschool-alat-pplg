<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Profile Information Card -->
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 overflow-hidden shadow-xl">
                <div class="p-8">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="relative">
                            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-600 to-pink-500 flex items-center justify-center text-white text-2xl font-bold overflow-hidden">
                                @if($user->foto_profil)
                                    <img src="{{ Storage::url($user->foto_profil) }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                @endif
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Profile Information</h2>
                            <p class="text-gray-400 text-sm">Update your account's profile information.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Nomor WhatsApp</label>
                            <input type="text" name="no_wa" value="{{ old('no_wa', $user->no_wa) }}" placeholder="08xxxxxxxxxx"
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <p class="text-gray-500 text-xs mt-1">Diperlukan untuk notifikasi denda via WhatsApp.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Foto Profil</label>
                            <input type="file" name="foto_profil" accept="image/*"
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white file:mr-2 file:py-1 file:px-3 file:rounded-lg file:bg-purple-600 file:text-white file:border-0 file:cursor-pointer">
                            <p class="text-gray-500 text-xs mt-1">Format: JPG, PNG. Maksimal 2MB.</p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-500 hover:from-purple-500 hover:to-pink-400 rounded-xl text-white font-semibold transition transform hover:scale-[1.02] shadow-lg shadow-purple-500/20">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="bg-[#1e1e2d] rounded-2xl border border-gray-800 overflow-hidden shadow-xl">
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            🔒
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Update Password</h2>
                            <p class="text-gray-400 text-sm">Change your account password.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Current Password</label>
                            <input type="password" name="current_password" required
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">New Password</label>
                            <input type="password" name="password" required
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Confirm Password</label>
                            <input type="password" name="password_confirmation" required
                                class="w-full bg-[#2b2b3d] border border-gray-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-500 hover:from-blue-500 hover:to-purple-400 rounded-xl text-white font-semibold transition transform hover:scale-[1.02] shadow-lg shadow-blue-500/20">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Account Card (Hanya untuk peminjam & petugas) -->
            @if($user->role !== 'admin')
            <div class="bg-[#1e1e2d] rounded-2xl border border-red-800 overflow-hidden shadow-xl">
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                            ⚠️
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-red-400">Delete Account</h2>
                            <p class="text-gray-400 text-sm">Permanently delete your account.</p>
                        </div>
                    </div>

                    <p class="text-gray-400 text-sm mb-6">Setelah akun dihapus, semua data Anda akan hilang permanen. Harap konfirmasi password Anda.</p>

                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun? Semua data akan hilang.')">
                        @csrf
                        @method('DELETE')
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Confirm Password</label>
                            <input type="password" name="password" required
                                class="w-full bg-[#2b2b3d] border border-red-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-red-500">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 rounded-xl text-white font-semibold transition transform hover:scale-[1.02] shadow-lg shadow-red-500/20">
                                Hapus Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if(session('status') === 'profile-updated')
    <script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Profil berhasil diperbarui.', timer: 2000, showConfirmButton: false, background: '#1e1e2d', color: '#fff' });</script>
    @elseif(session('status') === 'password-updated')
    <script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Password berhasil diubah.', timer: 2000, showConfirmButton: false, background: '#1e1e2d', color: '#fff' });</script>
    @endif

    @if($errors->any())
    <script>Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ $errors->first() }}', background: '#1e1e2d', color: '#fff' });</script>
    @endif
</x-app-layout>