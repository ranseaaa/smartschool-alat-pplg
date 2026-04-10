<x-app-layout>
    <div class="py-12 bg-[#0f0f1a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-tight">Manajemen <span class="text-purple-500">Pengguna</span></h2>
                <a href="{{ route('user.create') }}" class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-6 py-3 rounded-2xl font-black text-xs tracking-widest uppercase transition transform hover:scale-105">
                    Tambah User
                </a>
            </div>

            <div class="bg-[#1e1e2d] overflow-hidden shadow-2xl rounded-[2.5rem] border border-gray-800 p-8">
                <div class="overflow-x-auto">
                    <table id="user-table" class="min-w-full divide-y divide-gray-700">
                        <thead>
                            <tr class="text-gray-500 text-xs uppercase tracking-widest">
                                <th class="px-6 py-4">NO</th>
                                <th class="px-6 py-4">Nama</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data akan diisi via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Custom styling untuk dark mode - semua teks abu-abu */
        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: #cbd5e1 !important;
        }

        /* Warna label "Cari:" menjadi abu-abu */
        .dataTables_wrapper .dataTables_filter label {
            color: #94a3b8 !important;
            font-weight: normal;
        }

        /* Input search */
        .dataTables_wrapper .dataTables_filter input {
            background: #2b2b3d;
            border: 1px solid #4a4a5a;
            color: white;
            border-radius: 1rem;
            padding: 0.3rem 1rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: #8b5cf6;
        }

        /* Semua header tabel menjadi abu-abu */
        table.dataTable thead th {
            color: #94a3b8 !important;
            font-weight: 500;
        }

        /* Pagination buttons */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #cbd5e1 !important;
            background: #1e1e2d;
            border: 1px solid #4a4a5a;
            border-radius: 0.5rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #8b5cf6 !important;
            color: white !important;
            border-color: #8b5cf6;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #6d28d9 !important;
            color: white !important;
        }
        table.dataTable thead th {
            border-bottom-color: #4a4a5a;
        }
        table.dataTable.no-footer {
            border-bottom-color: #4a4a5a;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            // Ambil data dari server
            $.ajax({
                url: '{{ route("user.json") }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    var users = response.data;
                    var tbody = '';
                    $.each(users, function(index, user) {
                        var nomor = index + 1;
                        var roleClass = '';
                        if (user.role == 'admin') roleClass = 'bg-purple-500/20 text-purple-400';
                        else if (user.role == 'petugas') roleClass = 'bg-blue-500/20 text-blue-400';
                        else roleClass = 'bg-green-500/20 text-green-400';
                        
                        // ========== PERUBAHAN: Aksi untuk admin = kosong ==========
                        var actionButtons = '';
                        if (user.role !== 'admin') {
                            // Tombol edit (selalu ada untuk non-admin)
                            var editButton = `<a href="/user/${user.id}/edit" class="text-yellow-500 hover:text-yellow-400 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>`;
                            // Tombol hapus hanya untuk petugas/peminjam (bukan admin)
                            var deleteButton = '';
                            if (user.role !== 'admin') {
                                deleteButton = `<form action="/user/${user.id}" method="POST" style="display:inline;">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn-delete text-red-500 hover:text-red-400 transition">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>`;
                            }
                            actionButtons = `<div class="flex justify-center gap-3">${editButton} ${deleteButton}</div>`;
                        } else {
                            // Admin: tidak ada tombol aksi
                            actionButtons = `<span class="text-gray-500 text-xs">-</span>`;
                        }
                        
                        tbody += `<tr class="border-b border-gray-800/50 hover:bg-[#2b2b3d]/50 transition">
                            <td class="px-6 py-4 text-gray-400 text-center">${nomor}</td>
                            <td class="px-6 py-4 text-gray-400">${escapeHtml(user.name)}</td>
                            <td class="px-6 py-4 text-gray-400 text-sm">${escapeHtml(user.email)}</td>
                            <td class="px-6 py-4"><span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest ${roleClass}">${user.role}</span></td>
                            <td class="px-6 py-4">${actionButtons}</td>
                         </tr>`;
                    });
                    $('#user-table tbody').html(tbody);
                    
                    // Inisialisasi DataTables
                    var table = $('#user-table').DataTable({
                        pageLength: 10,
                        language: {
                            search: "Cari:",
                            lengthMenu: "Tampilkan _MENU_ data per halaman",
                            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                            paginate: {
                                previous: "Sebelumnya",
                                next: "Selanjutnya"
                            }
                        },
                        responsive: true
                    });

                    // SweetAlert konfirmasi hapus (event binding ke tombol dengan class btn-delete)
                    $(document).on('click', '.btn-delete', function(e) {
                        e.preventDefault();
                        let form = $(this).closest('form');
                        Swal.fire({
                            title: 'Yakin hapus pengguna?',
                            text: "Data yang dihapus tidak dapat dikembalikan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal',
                            background: '#1e1e2d',
                            color: '#fff'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: 'Pastikan endpoint /user/json tersedia.',
                        confirmButtonColor: '#8b5cf6',
                        background: '#1e1e2d',
                        color: '#fff'
                    });
                }
            });
        });
        
        // Fungsi untuk menghindari XSS
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
    </script>

    <!-- Notifikasi sukses dari session -->
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false,
            background: '#1e1e2d',
            color: '#fff'
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33',
            background: '#1e1e2d',
            color: '#fff'
        });
    </script>
    @endif
</x-app-layout>