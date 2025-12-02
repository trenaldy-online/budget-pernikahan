<x-guest-layout>
    <div class="flex min-h-screen bg-[#FDFBF7]">

        <div class="w-full lg:w-1/2 flex flex-col justify-center p-8 sm:p-12 lg:p-20 bg-white shadow-xl z-10 relative">
            <div class="max-w-md mx-auto w-full">
                <div class="mb-8 text-center">
                    <svg class="w-12 h-12 text-[#D4AF37] mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                    <h2 class="mt-4 text-3xl font-serif font-bold text-gray-900">Welcome Back</h2>
                    <p class="mt-2 text-sm text-gray-500">Silakan masuk untuk mengelola pernikahan impian Anda.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                            class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                            placeholder="Masukkan email Anda">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-[#D4AF37] hover:text-[#B8860B] font-medium transition">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-[#D4AF37] focus:border-transparent transition"
                            placeholder="Masukkan password">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#D4AF37] focus:ring-[#D4AF37]" name="remember">
                            <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#D4AF37] hover:bg-[#B8860B] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#D4AF37] transition">
                        Sign in
                    </button>

                    <div class="text-center text-sm text-gray-500">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-medium text-[#D4AF37] hover:text-[#B8860B] transition">Daftar sekarang</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-[#FDFBF7] to-[#F3E5AB] relative overflow-hidden justify-center items-center p-12">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-[#D4AF37] opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-[#D4AF37] opacity-10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 max-w-lg text-gray-900">
                <div class="w-20 h-20 bg-white/50 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-8 shadow-sm border border-white/60">
                    <svg class="w-10 h-10 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                
                <h2 class="text-4xl font-serif font-bold mb-6 text-gray-900 leading-tight">Wujudkan Pernikahan <br> <span class="text-[#D4AF37]">Impian Anda</span>.</h2>
                <p class="text-lg text-gray-600 mb-10 leading-relaxed">Kelola anggaran, pantau pengeluaran, dan atur semua persiapan pernikahan dalam satu aplikasi yang elegan dan mudah digunakan.</p>

                <ul class="space-y-5">
                    <li class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-[#D4AF37]/20 flex items-center justify-center mt-1">
                            <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">Manajemen Anggaran Cerdas</h4>
                            <p class="text-gray-500 text-sm">Pantau rencana vs realisasi budget secara real-time.</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-[#D4AF37]/20 flex items-center justify-center mt-1">
                            <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">Checklist Terintegrasi</h4>
                            <p class="text-gray-500 text-sm">Tandai tugas yang selesai langsung dari dashboard.</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-[#D4AF37]/20 flex items-center justify-center mt-1">
                            <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-gray-800">Multi-Event Support</h4>
                            <p class="text-gray-500 text-sm">Kelola acara Lamaran dan Pernikahan secara terpisah.</p>
                        </div>
                    </li>
                </ul>

                <div class="mt-12 bg-white/60 backdrop-blur-md p-6 rounded-2xl border border-white/50 shadow-sm">
                   <div class="flex items-center space-x-4">
                       <div class="w-12 h-12 bg-gray-200 rounded-full overflow-hidden">
                           <svg class="w-full h-full text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                       </div>
                       <div>
                           <h5 class="font-bold text-gray-900">Siti & Budi</h5>
                           <p class="text-xs text-[#D4AF37]">Pengguna Happy</p>
                       </div>
                   </div>
                   <p class="mt-4 text-gray-600 italic text-sm">"Aplikasi ini sangat membantu kami menjaga budget tetap aman sampai hari H. Tampilannya juga mewah sekali!"</p>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>