<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop IT - Front Page</title>
    <!-- Menggunakan Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        /* Mengamankan transisi perubahan warna agar mulus saat di-klik */
        body, .card-box, .hero-bg {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>
</head>
<body id="body-root" class="bg-gray-50 text-slate-800 font-sans min-h-screen">

    <!-- HEADER / HERO BANNER BERGELOMBANG -->
    <div id="hero-banner" class="hero-bg relative w-full bg-gradient-to-r from-sky-100 via-purple-50 to-indigo-100 pb-24 pt-6 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                    🚀
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-800" id="logo-text">Workshop <span class="text-blue-600">IT</span></span>
            </div>
            
            <!-- Navigasi Kanan dengan Route Aktif & Dark Mode Toggle -->
            <div class="flex items-center space-x-6">
                <a href="{{ route('frontend.experience') }}" class="nav-link text-sm font-medium text-slate-600 hover:text-slate-900 transition">Experience</a>
                <a href="{{ route('frontend.projects') }}" class="nav-link text-sm font-medium text-slate-600 hover:text-slate-900 transition">Projects</a>
                <a href="{{ route('frontend.about') }}" class="nav-link text-sm font-medium text-slate-600 hover:text-slate-900 transition">About</a>
                <a href="{{ route('frontend.contact') }}" class="nav-link text-sm font-medium text-slate-600 hover:text-slate-900 transition">Contact</a>
                
                <!-- Tombol Saklar Toggle (Pill Switch) -->
                <button id="theme-toggle" type="button" class="relative inline-flex h-6 w-11 items-center rounded-full bg-slate-300 transition-colors focus:outline-none cursor-pointer">
                    <span class="sr-only">Toggle Theme</span>
                    <!-- Lingkaran Putih di Dalam Saklar -->
                    <span id="toggle-circle" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform translate-x-1"></span>
                </button>

                <a href="{{ route('login') }}" class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-semibold hover:bg-blue-700 shadow-md shadow-blue-200 transition">
                    Login Admin
                </a>
            </div>
        </div>

        <!-- Efek Kelengkungan Ombak di Bawah Banner -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden line-height-0">
            <svg class="relative block w-full h-[40px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path id="wave-path" d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V0C26.9,3,57.05,11.58,85.13,19.94,141.17,36.58,197.6,56.61,255.81,59.21A284.14,284.14,0,0,0,321.39,56.44Z" fill="#f9fafb"></path>
            </svg>
        </div>
    </div>

    <!-- AREA DAFTAR WORKSHOP / PEMBICARA -->
    <div class="max-w-5xl mx-auto px-6 -mt-12 relative z-10 pb-16">
        <div class="space-y-8">
            @forelse($workshops as $row)
                @php
                    // Path foto disimpan di kolom 'gambar', contoh isinya: asset/image/Eldorado_Sinaga.jpeg
                    // File fisiknya ada di folder: public/asset/image/
                    $fotoUrl = $row->gambar ? asset($row->gambar) : null;
                    $inisial = strtoupper(substr($row->pembicara, 0, 1));
                @endphp

                <!-- KARTU PROFIL PEMBICARA -->
                <div class="card-box bg-white rounded-3xl p-8 shadow-xl shadow-slate-100 border border-slate-100 flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-12 max-w-3xl mx-auto transition hover:scale-[1.01]">
                    
                    <!-- Foto Melingkar dengan Fallback Inisial -->
                    <div class="relative w-44 h-44 flex-shrink-0">
                        <div class="absolute inset-0 bg-indigo-500/10 rounded-full blur-xl scale-110"></div>
                        <div class="w-full h-full rounded-full overflow-hidden border-4 border-white shadow-lg relative z-10 bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center container-img-profile">

                            @if($fotoUrl)
                                <img src="{{ $fotoUrl }}"
                                     alt="{{ $row->pembicara }}"
                                     class="w-full h-full object-cover profile-img"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @endif

                            <div class="w-full h-full items-center justify-center text-white font-extrabold text-4xl {{ $fotoUrl ? 'hidden' : 'flex' }}">
                                {{ $inisial }}
                            </div>
                        </div>
                    </div>

                    <!-- Detail Data Workshop -->
                    <div class="flex-1 text-center md:text-left space-y-3">
                        <div>
                            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight card-title">{{ $row->pembicara }}</h2>
                            <p class="text-indigo-600 font-semibold text-sm tracking-wide mt-1 card-subtitle">{{ $row->tema }}</p>
                        </div>
                        
                        <div class="text-xs text-slate-400 space-y-1 card-meta">
                            <p>📍 <span class="font-medium text-slate-600 card-subtext">{{ $row->lokasi }}</span></p>
                            <p>📅 <span class="font-medium text-slate-600 card-subtext">{{ \Carbon\Carbon::parse($row->tanggal)->format('d F Y') }}</span></p>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('frontend.workshop.show', $row->id_workshop) }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-100 transition duration-200">
                                View Detail →
                            </a>
                        </div>
                    </div>

                </div>
            @empty
                <!-- Tampilan Jika Data Kosong -->
                <div class="card-box bg-white rounded-2xl p-12 shadow-sm border border-slate-200 text-center text-slate-400 max-w-3xl mx-auto">
                    📭 Belum ada data workshop saat ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- SCRIPT INTERAKTIF JAVASCRIPT UNTUK FORCE ON/OFF MODE -->
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const toggleCircle = document.getElementById('toggle-circle');
        const bodyRoot = document.getElementById('body-root');
        const heroBanner = document.getElementById('hero-banner');
        const wavePath = document.getElementById('wave-path');
        const logoText = document.getElementById('logo-text');
        
        // Load status terakhir dari memori browser
        let isDark = localStorage.getItem('theme-mode') === 'dark';

        function applyTheme(dark) {
            const cardBoxes = document.querySelectorAll('.card-box');
            const navLinks = document.querySelectorAll('.nav-link');
            const cardTitles = document.querySelectorAll('.card-title');
            const cardSubtexts = document.querySelectorAll('.card-subtext');
            const imgContainers = document.querySelectorAll('.container-img-profile');

            if (dark) {
                // Jalankan Mode Gelap
                bodyRoot.className = "bg-slate-950 text-slate-100 font-sans min-h-screen";
                heroBanner.className = "hero-bg relative w-full bg-slate-900 pb-24 pt-6 shadow-sm border-b border-slate-800";
                wavePath.setAttribute('fill', '#020617'); 
                themeToggleBtn.className = "relative inline-flex h-6 w-11 items-center rounded-full bg-indigo-600 focus:outline-none cursor-pointer";
                toggleCircle.className = "inline-block h-4 w-4 transform rounded-full bg-white transition-transform translate-x-6";
                logoText.className = "text-xl font-bold tracking-tight text-white";

                navLinks.forEach(el => {
                    el.classList.remove('text-slate-600', 'hover:text-slate-900');
                    el.classList.add('text-slate-400', 'hover:text-white');
                });
                
                cardBoxes.forEach(el => el.className = "card-box bg-slate-900 rounded-3xl p-8 shadow-none border border-slate-800 flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-12 max-w-3xl mx-auto transition hover:scale-[1.01]");
                cardTitles.forEach(el => el.className = "text-3xl font-extrabold text-white tracking-tight card-title");
                cardSubtexts.forEach(el => el.className = "font-medium text-slate-400 card-subtext");
                imgContainers.forEach(el => {
                    el.classList.remove('border-white');
                    el.classList.add('border-slate-800');
                });
                
                localStorage.setItem('theme-mode', 'dark');
            } else {
                // Jalankan Mode Terang
                bodyRoot.className = "bg-gray-50 text-slate-800 font-sans min-h-screen";
                heroBanner.className = "hero-bg relative w-full bg-gradient-to-r from-sky-100 via-purple-50 to-indigo-100 pb-24 pt-6 shadow-sm";
                wavePath.setAttribute('fill', '#f9fafb'); 
                themeToggleBtn.className = "relative inline-flex h-6 w-11 items-center rounded-full bg-slate-300 transition-colors focus:outline-none cursor-pointer";
                toggleCircle.className = "inline-block h-4 w-4 transform rounded-full bg-white transition-transform translate-x-1";
                logoText.className = "text-xl font-bold tracking-tight text-slate-800";

                navLinks.forEach(el => {
                    el.classList.remove('text-slate-400', 'hover:text-white');
                    el.classList.add('text-slate-600', 'hover:text-slate-900');
                });

                cardBoxes.forEach(el => el.className = "card-box bg-white rounded-3xl p-8 shadow-xl shadow-slate-100 border border-slate-100 flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-12 max-w-3xl mx-auto transition hover:scale-[1.01]");
                cardTitles.forEach(el => el.className = "text-3xl font-extrabold text-slate-800 tracking-tight card-title");
                cardSubtexts.forEach(el => el.className = "font-medium text-slate-600 card-subtext");
                imgContainers.forEach(el => {
                    el.classList.remove('border-slate-800');
                    el.classList.add('border-white');
                });
                
                localStorage.setItem('theme-mode', 'light');
            }
        }

        // Jalankan setelan awal saat pertama dibuka
        applyTheme(isDark);

        // Aksi ketika tombol on/off diklik
        themeToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation(); 
            isDark = !isDark;
            applyTheme(isDark);
        });
    </script>

</body>
</html>