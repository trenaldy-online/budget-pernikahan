<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wedding Planner - Rencanakan Pernikahan Impian</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-[#FDFBF7] text-gray-800">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <div class="w-full lg:w-1/2 bg-white flex flex-col justify-between relative z-10 p-8 lg:p-16">
            
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <svg class="w-8 h-8 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    <span class="text-xl font-serif font-bold text-gray-900 tracking-wide">WeddingPlanner</span>
                </div>

                <div class="lg:hidden">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/events/lamaran') }}" class="text-sm font-semibold text-gray-900 hover:text-[#D4AF37]">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-900 hover:text-[#D4AF37]">Log in</a>
                        @endauth
                    @endif
                </div>
            </div>

            <div class="my-auto py-12 lg:py-0">
                <span class="inline-block py-1 px-3 rounded-full bg-[#D4AF37]/10 text-[#B8860B] text-xs font-bold tracking-wider uppercase mb-6">
                    Aplikasi Perencana Pernikahan #1
                </span>
                
                <h1 class="text-5xl lg:text-6xl font-serif font-bold text-gray-900 leading-tight mb-6">
                    Rencanakan <br>
                    <span class="text-[#D4AF37]">Hari Bahagia</span> <br>
                    Tanpa Drama.
                </h1>
                
                <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-md">
                    Kelola budget, checklist kegiatan, hingga daftar tamu dalam satu aplikasi yang elegan. Wujudkan pernikahan impian Anda dengan perencanaan yang matang.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/events/lamaran') }}" class="px-8 py-4 bg-[#D4AF37] hover:bg-[#B8860B] text-white font-bold rounded-xl shadow-lg shadow-[#D4AF37]/30 transition transform hover:-translate-y-1 text-center">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-[#D4AF37] hover:bg-[#B8860B] text-white font-bold rounded-xl shadow-lg shadow-[#D4AF37]/30 transition transform hover:-translate-y-1 text-center">
                                Mulai Sekarang (Gratis)
                            </a>
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-white border border-gray-200 hover:border-[#D4AF37] hover:text-[#D4AF37] text-gray-700 font-bold rounded-xl transition text-center">
                                Masuk Akun
                            </a>
                        @endauth
                    @endif
                </div>

                <div class="mt-12 flex items-center gap-6 text-sm text-gray-500">
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full bg-gray-200 border-2 border-white"></div>
                        <div class="w-8 h-8 rounded-full bg-gray-300 border-2 border-white"></div>
                        <div class="w-8 h-8 rounded-full bg-gray-400 border-2 border-white flex items-center justify-center text-[10px] font-bold text-white">+2k</div>
                    </div>
                    <p>Digunakan oleh 2.000+ pasangan.</p>
                </div>
            </div>

            <div class="text-xs text-gray-400 mt-auto">
                &copy; {{ date('Y') }} WeddingPlanner App. All rights reserved.
            </div>
        </div>

        <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-[#FDFBF7] to-[#F3E5AB] relative overflow-hidden items-center justify-center p-20">
            
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#D4AF37] rounded-full mix-blend-multiply filter blur-[128px] opacity-10 animate-blob"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-[#E5C768] rounded-full mix-blend-multiply filter blur-[128px] opacity-10 animate-blob animation-delay-2000"></div>

            @if (Route::has('login'))
                <div class="absolute top-8 right-8 z-20">
                    @auth
                        <a href="{{ url('/events/lamaran') }}" class="font-semibold text-gray-800 hover:text-[#D4AF37] transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-800 hover:text-[#D4AF37] transition mr-4">Log in</a>
                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-white text-[#D4AF37] font-bold rounded-lg shadow-sm hover:shadow-md transition">Register</a>
                    @endauth
                </div>
            @endif

            <div class="relative z-10 max-w-md space-y-10">
                
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/40 backdrop-blur-sm border border-white/50 hover:bg-white/60 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-[#D4AF37]/20 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Budgeting Cerdas</h3>
                        <p class="text-gray-600 mt-1 text-sm">Hitung otomatis sisa anggaran. Pisahkan budget Lamaran dan Pernikahan agar lebih teratur.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/40 backdrop-blur-sm border border-white/50 hover:bg-white/60 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-[#D4AF37]/20 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">To-Do List & Arsip</h3>
                        <p class="text-gray-600 mt-1 text-sm">Checklist semua kegiatan penting. Upload dan simpan bukti transfer vendor agar tidak hilang.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/40 backdrop-blur-sm border border-white/50 hover:bg-white/60 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-[#D4AF37]/20 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Analitik Visual</h3>
                        <p class="text-gray-600 mt-1 text-sm">Lihat grafik arus pengeluaran mingguan dan komposisi kategori secara visual dan mudah dipahami.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>