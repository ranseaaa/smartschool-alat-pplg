<x-app-layout>
    <div class="py-6 bg-[#0f0f1a] min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <h2 class="text-3xl font-black uppercase tracking-widest text-white">
                    HALO <span class="text-purple-500">{{ Auth::user()->name }}!</span> 🤘
                </h2>
                <p class="text-gray-500 text-[10px] font-black uppercase mt-1 italic tracking-widest">
                    Selamat datang di Pusat Kendali Peminjaman Alat PPLG
                </p>
            </div>

            @if(Auth::user()->role === 'peminjam')
                {{-- TAMPILAN UNTUK PEMINJAM (SISWA) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    {{-- KOTAK KIRI: SYARAT PINJAM --}}
                    <div class="bg-[#1e1e2d] p-8 rounded-[2.5rem] border border-purple-500/30 shadow-2xl relative overflow-hidden group">
                        <div class="relative z-10">
                            <h3 class="text-purple-500 text-sm font-black uppercase mb-6 tracking-widest flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Syarat Pinjam Alat
                            </h3>
                            <ul class="space-y-4 text-gray-300 font-bold uppercase text-[12px] tracking-wider">
                                <li class="flex items-start gap-3 p-3 bg-white/5 rounded-2xl border border-white/5 hover:bg-white/10 transition-all">
                                    <span class="text-purple-500 font-black">01.</span>
                                    <span>Jaga alat lab SMKN 1 Ciomas seperti menjaga barang sendiri.</span>
                                </li>
                                <li class="flex items-start gap-3 p-3 bg-white/5 rounded-2xl border border-white/5 hover:bg-white/10 transition-all">
                                    <span class="text-purple-500 font-black">02.</span>
                                    <span>Wajib dikembalikan sebelum jam pulang sekolah (15:00 WIB).</span>
                                </li>
                                <li class="flex items-start gap-3 p-3 bg-white/5 rounded-2xl border border-white/5 hover:bg-white/10 transition-all">
                                    <span class="text-purple-500 font-black">03.</span>
                                    <span>Segala kerusakan menjadi tanggung jawab penuh peminjam.</span>
                                </li>
                                <li class="flex items-start gap-3 p-3 bg-white/5 rounded-2xl border border-white/5 hover:bg-white/10 transition-all">
                                    <span class="text-purple-500 font-black">04.</span>
                                    <span>Dilarang membawa alat keluar tanpa izin Kaprog PPLG.</span>
                                </li>
                            </ul>
                        </div>
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-purple-500/5 rounded-full blur-3xl"></div>
                    </div>

                    {{-- KOTAK KANAN: MOTIVASI & RANDOM QUOTES --}}
                    <div id="quote-box" class="bg-gradient-to-br from-purple-600 via-purple-700 to-blue-800 p-8 rounded-[2.5rem] shadow-xl shadow-purple-500/20 flex flex-col items-center justify-center text-center relative overflow-hidden cursor-pointer group" onclick="changeQuote()">
                        
                        <div class="mb-8 animate-bounce group-hover:scale-110 transition-transform">
                            <div class="p-6 bg-white/10 rounded-full backdrop-blur-md border border-white/20 shadow-inner">
                                <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="relative z-10">
                            <h3 id="text-quote" class="text-white text-xl font-black uppercase italic leading-tight mb-4 tracking-tighter transition-all duration-500">
                                "First, solve the problem. Then, write the code."
                            </h3>
                            <div class="h-1 w-12 bg-white/40 mx-auto rounded-full mb-4"></div>
                            <p id="author-quote" class="text-purple-200 text-[9px] font-black uppercase tracking-[0.4em] opacity-80">
                                — John Johnson —
                            </p>
                        </div>

                        <p class="absolute bottom-4 text-[7px] text-white/30 uppercase font-bold tracking-[0.2em]">Klik kotak untuk ganti quotes</p>
                        
                        <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-white/10 rounded-full blur-[80px] animate-pulse"></div>
                    </div>

                </div>
            @else
                {{-- TAMPILAN UNTUK ADMIN / PETUGAS --}}
                <div class="bg-[#1e1e2d] p-10 rounded-[2.5rem] border border-gray-800 shadow-2xl">
                    <h2 class="text-2xl font-black text-white mb-6 uppercase tracking-widest text-purple-500">Panel Kontrol Admin</h2>
                    <div class="flex flex-col items-center justify-center py-20 border-2 border-dashed border-gray-800 rounded-3xl">
                        <p class="text-gray-600 text-[10px] font-black uppercase tracking-[0.3em]">Siap Mengelola Data Hari Ini.</p>
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- JAVASCRIPT: TARUH DI LUAR @IF AGAR DAPAT DIAKSES SAAT LOGIN --}}
    <script>
        const quotes = [
            { text: '"Coding itu kayak pacaran, salah dikit aja bisa ngambek (error)."', author: "Anak PPLG" },
            { text: '"First, solve the problem. Then, write the code."', author: "John Johnson" },
            { text: '"Experience is the name everyone gives to their mistakes."', author: "Oscar Wilde" },
            { text: '"Knowledge is power, but sharing it is a superpower."', author: "Ran Project" },
            { text: '"Simplicity is the soul of efficiency."', author: "Austin Freeman" },
            { text: '"Jangan berhenti pas capek, berhentilah pas beres (dan gak bug)."', author: "Motivasi SMK" },
            { text: '"Code is like humor. When you have to explain it, it’s bad."', author: "Cory House" }
        ];

        function changeQuote() {
            const quoteText = document.getElementById('text-quote');
            const quoteAuthor = document.getElementById('author-quote');
            
            if(!quoteText || !quoteAuthor) return;

            // Efek Fade Out
            quoteText.style.opacity = 0;
            quoteAuthor.style.opacity = 0;

            setTimeout(() => {
                const randomIndex = Math.floor(Math.random() * quotes.length);
                quoteText.innerText = quotes[randomIndex].text;
                quoteAuthor.innerText = `— ${quotes[randomIndex].author} —`;
                
                // Efek Fade In
                quoteText.style.opacity = 1;
                quoteAuthor.style.opacity = 1;
            }, 300);
        }
    </script>
</x-app-layout>