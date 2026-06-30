<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project['judul'] }} - Workshop IT</title>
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
            <a href="{{ route('frontend.projects') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                ← Kembali ke Projects
            </a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-4xl mx-auto px-6 py-12 w-full flex-grow">

        <!-- Badge Kategori -->
        <span class="text-xs bg-{{ $project['kategori_warna'] }}-50 text-{{ $project['kategori_warna'] }}-700 font-bold px-3 py-1 rounded-full">
            {{ $project['kategori'] }}
        </span>

        <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight mt-4 mb-6">
            {{ $project['judul'] }}
        </h1>

        <!-- Gambar Banner -->
        <div class="rounded-2xl overflow-hidden shadow-md mb-8 h-72 md:h-96 bg-gray-200">
            <img src="{{ $project['gambar'] }}" alt="{{ $project['judul'] }}" class="w-full h-full object-cover">
        </div>

        <!-- Deskripsi Lengkap -->
        <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-8 mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-3">Tentang Proyek</h2>
            <p class="text-gray-600 leading-relaxed text-sm">
                {{ $project['deskripsi_lengkap'] }}
            </p>
        </div>

        <!-- Fitur Utama -->
        <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-8 mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Fitur Utama</h2>
            <ul class="space-y-3">
                @foreach($project['fitur'] as $fitur)
                    <li class="flex items-start gap-3 text-sm text-gray-600">
                        <span class="text-blue-600 font-bold mt-0.5">✓</span>
                        <span>{{ $fitur }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Tech Stack -->
        <div class="bg-white rounded-2xl shadow-xs border border-gray-100 p-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Teknologi yang Digunakan</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($project['tech'] as $tech)
                    <span class="text-xs bg-gray-50 text-gray-700 border border-gray-200 px-3 py-1.5 rounded-lg font-medium">{{ $tech }}</span>
                @endforeach
            </div>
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