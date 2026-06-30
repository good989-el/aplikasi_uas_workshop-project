<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience - Workshop IT</title>
    <!-- Menggunakan Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans min-h-screen flex flex-col justify-between">

    <!-- NAVIGATION BAR -->
    <nav class="bg-white shadow-xs border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-1">
                <span class="text-xl font-extrabold text-blue-950">Workshop<span class="text-blue-500 text-xs">IT</span></span>
            </div>
            <a href="{{ route('frontend.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                ← Kembali ke Home
            </a>
        </div>
    </nav>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="max-w-4xl mx-auto px-6 py-12 w-full flex-grow">
        
        <!-- HEADER SECTION -->
        <div class="text-center mb-16">
            <div class="inline-flex p-3 bg-blue-50 rounded-2xl text-blue-600 mb-4 shadow-xs">
                <!-- Icon Briefcase / Koper -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 .414-.336.75-.75.75H4.5a.75.75 0 0 1-.75-.75v-4.25m16.5 0a2.25 2.25 0 0 0-2.25-2.25H10.5A2.25 2.25 0 0 0 8.25 12a2.25 2.25 0 0 0-2.25 2.25m16.5 0V12a2.25 2.25 0 0 0-2.25-2.25H3.75A2.25 2.25 0 0 0 1.5 12v2.15m16.5 0H3.75m16.5 0a2.25 2.25 0 0 1-2.25 2.25H3.75a2.25 2.25 0 0 1-2.25-2.25M16.5 7.5V6a2.25 2.25 0 0 0-2.25-2.25h-4.5A2.25 2.25 0 0 0 7.5 6v1.5m9 0h-9" />
                </svg>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">My Professional Journey</h1>
            <p class="text-gray-500 max-w-md mx-auto text-sm leading-relaxed">Rekam jejak pengalaman kerja, proyek, dan kontribusi profesional yang telah saya lalui.</p>
        </div>

        <!-- TIMELINE CONTAINER -->
        <div class="relative border-l-2 border-gray-200 ml-4 md:ml-32 space-y-12">
            
            <!-- EXPERIENCE ITEM 1 -->
            <div class="relative pl-8">
                <!-- Dot Penanda di Garis Timeline -->
                <span class="absolute -left-[11px] top-1.5 bg-blue-600 border-4 border-white w-5 h-5 rounded-full shadow-xs"></span>
                
                <!-- Label Waktu (Desktop: Sebelah kiri garis, Mobile: Di bawah judul) -->
                <div class="md:absolute md:-left-36 md:top-1 md:w-28 md:text-right">
                    <span class="inline-block bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">2024 - Sekarang</span>
                </div>

                <!-- Card Content -->
                <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 hover:shadow-md transition duration-200">
                    <h3 class="text-lg font-bold text-gray-900">Lead Web Developer</h3>
                    <p class="text-sm font-semibold text-blue-600 mb-3">PT. Teknologi Nusantara</p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Bertanggung jawab dalam merancang skema database, memimpin tim developer internal, serta membangun ekosistem aplikasi berbasis framework modern untuk kebutuhan enterprise skala besar.
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">Laravel</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">MySQL</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">Tailwind CSS</span>
                    </div>
                </div>
            </div>

            <!-- EXPERIENCE ITEM 2 -->
            <div class="relative pl-8">
                <span class="absolute -left-[11px] top-1.5 bg-gray-400 border-4 border-white w-5 h-5 rounded-full shadow-xs"></span>
                
                <div class="md:absolute md:-left-36 md:top-1 md:w-28 md:text-right">
                    <span class="inline-block bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full">2022 - 2024</span>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 hover:shadow-md transition duration-200">
                    <h3 class="text-lg font-bold text-gray-900">Full-Stack Programmer</h3>
                    <p class="text-sm font-semibold text-blue-600 mb-3">Creative Digital Agency</p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Mengembangkan sistem e-commerce serta aplikasi katalog interaktif kostumisasi untuk klien bisnis lokal, mengoptimalkan query database, dan memastikan performa loading page yang optimal.
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">PHP</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">Bootstrap</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">PostgreSQL</span>
                    </div>
                </div>
            </div>

            <!-- EXPERIENCE ITEM 3 -->
            <div class="relative pl-8">
                <span class="absolute -left-[11px] top-1.5 bg-gray-400 border-4 border-white w-5 h-5 rounded-full shadow-xs"></span>
                
                <div class="md:absolute md:-left-36 md:top-1 md:w-28 md:text-right">
                    <span class="inline-block bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full">2021 - 2022</span>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 hover:shadow-md transition duration-200">
                    <h3 class="text-lg font-bold text-gray-900">Junior IT Support</h3>
                    <p class="text-sm font-semibold text-blue-600 mb-3">Sistem Informasi Center</p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Melakukan maintenance hardware jaringan komputer perusahaan, konfigurasi server lokal, serta troubleshooting berkala terhadap sistem manajemen data internal organisasi.
                    </p>
                    <div class="flex flex-wrap gap-2 mt-4">
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">Networking</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">Linux</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-medium">Hardware</span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER SECTION -->
    <footer class="bg-white border-t border-gray-100 py-6">
        <div class="max-w-5xl mx-auto px-6 text-center text-xs text-gray-400">
            <p>© 2026 Sistem Informasi Manajemen | Project. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>