<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Workshop IT</title>
    <!-- Menggunakan Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans min-h-screen flex flex-col justify-between">

    <!-- NAVIGATION BAR -->
    <nav class="bg-white shadow-xs border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-1">
                <span class="text-xl font-extrabold text-blue-950">Workshop<span class="text-blue-500 text-xs">IT</span></span>
            </div>
            <a href="{{ route('frontend.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                ← Kembali ke Home
            </a>
        </div>
    </nav>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="max-w-6xl mx-auto px-6 py-12 w-full flex-grow">
        
        <!-- HEADER SECTION -->
        <div class="text-center mb-16">
            <div class="inline-flex p-3 bg-blue-50 rounded-2xl text-blue-600 mb-4 shadow-xs">
                <!-- Icon Rocket -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.6-5.84a14.926 14.926 0 0 1 5.84-2.58m-5.84 2.58v5.84m6 6v6m0 0h.008v.008H21v-.008Zm-3.112-4.577L12 12.013M12 12.013l-3.112 3.113m3.112-3.113l3.113 3.113M12 12.013l-3.113-3.113" />
                </svg>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">My Creative Projects</h1>
            <p class="text-gray-500 max-w-md mx-auto text-sm leading-relaxed">Daftar produk, aplikasi, dan sistem teknologi yang telah saya rancang dan kembangkan.</p>
        </div>

        <!-- PROJECTS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($projects as $project)
                <!-- PROJECT CARD -->
                <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-lg transition duration-300">
                    <div>
                        <!-- Project Image Banner -->
                        <div class="h-48 overflow-hidden bg-gray-200 relative">
                            <img src="{{ $project['gambar'] }}" alt="{{ $project['judul'] }}" class="w-full h-full object-cover">
                        </div>
                        <!-- Card Body -->
                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs bg-{{ $project['kategori_warna'] }}-50 text-{{ $project['kategori_warna'] }}-700 font-bold px-2.5 py-0.5 rounded-full">{{ $project['kategori'] }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $project['judul'] }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                {{ $project['deskripsi'] }}
                            </p>
                        </div>
                    </div>
                    <!-- Card Footer (Tech Badges) -->
                    <div class="px-6 pb-6 border-t border-gray-50 pt-4 bg-gray-50/50">
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            @foreach($project['tech'] as $tech)
                                <span class="text-[11px] bg-white text-gray-600 border border-gray-200 px-2 py-0.5 rounded-md font-medium">{{ $tech }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('frontend.projects.show', $project['slug']) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                            Lihat Detail Proyek →
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    </main>

    <!-- FOOTER SECTION -->
    <footer class="bg-white border-t border-gray-100 py-6">
        <div class="max-w-6xl mx-auto px-6 text-center text-xs text-gray-400">
            <p>© 2026 Sistem Informasi Manajemen | Project. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>