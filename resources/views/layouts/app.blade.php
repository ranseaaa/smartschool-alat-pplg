<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* 1. Mengubah kotak putih dropdown jadi gelap */
        .py-1.bg-white, 
        [x-show="open"] .bg-white,
        .absolute.z-50.mt-2.rounded-md.shadow-lg.bg-white {
            background-color: #1e1e2d !important;
            border: 1px solid #2d2d3f !important;
        }

        /* 2. Mengubah warna teks di dalam dropdown (Profile, Log Out, dll) */
        .block.px-4.py-2.text-sm.leading-5.text-gray-700,
        .block.w-full.px-4.py-2.text-start.text-sm.leading-5.text-gray-700 {
            color: #d1d5db !important;
            background-color: transparent !important;
        }

        /* 3. Efek saat menu di-hover */
        .block.px-4.py-2.text-sm.leading-5.text-gray-700:hover,
        .block.w-full.px-4.py-2.text-start.text-sm.leading-5.text-gray-700:hover {
            background-color: #2b2b3d !important;
            color: #ffffff !important;
        }

        /* 4. Menghilangkan garis halus putih di dropdown */
        .ring-1.ring-black.ring-opacity-5 {
            --tw-ring-opacity: 0 !important;
        }

        /* Navbar styling */
        nav {
            background-color: #1e1e2d !important;
        }
        nav a, nav button {
            color: #d1d5db !important;
        }
        nav a:hover, nav button:hover {
            color: #ffffff !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-[#0f0f1a]">
    <div class="min-h-screen bg-[#0f0f1a]">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    <!-- SweetAlert konfirmasi logout -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cari tombol logout dengan class 'logout-btn' atau id 'logout-btn'
            const logoutBtn = document.querySelector('#logout-btn, .logout-btn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin logout?',
                        text: "Anda akan keluar dari sistem.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, logout!',
                        cancelButtonText: 'Batal',
                        background: '#1e1e2d',
                        color: '#fff'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Submit form logout yang ada di navigation
                            const logoutForm = document.querySelector('#logout-form, form[action*="logout"]');
                            if (logoutForm) {
                                logoutForm.submit();
                            } else {
                                window.location.href = '{{ route("logout") }}';
                            }
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>