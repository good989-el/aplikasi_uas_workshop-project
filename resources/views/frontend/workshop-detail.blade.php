<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $workshop->tema }} - Workshop IT</title>
    <!-- Menggunakan Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-slate-800 font-sans min-h-screen">

    <!-- HEADER / HERO BANNER BERGELOMBANG -->
    <div class="relative w-full bg-gradient-to-r from-sky-100 via-purple-50 to-indigo-100 pb-24 pt-6 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                    🚀
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-800">Workshop <span class="text-blue-600">IT</span></span>
            </div>

            <a href="{{ route('frontend.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
                ← Kembali ke Beranda
            </a>
        </div>

        <!-- Efek Kelengkungan Ombak di Bawah Banner -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden line-height-0">
            <svg class="relative block w-full h-[40px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V0C26.9,3,57.05,11.58,85.13,19.94,141.17,36.58,197.6,56.61,255.81,59.21A284.14,284.14,0,0,0,321.39,56.44Z" fill="#f9fafb"></path>
            </svg>
        </div>
    </div>

    <!-- DETAIL WORKSHOP -->
    <div class="max-w-3xl mx-auto px-6 -mt-12 relative z-10 pb-16">
        @php
            $fotoUrl = $workshop->gambar ? asset($workshop->gambar) : null;
            $inisial = strtoupper(substr($workshop->pembicara, 0, 1));
        @endphp

        <div class="bg-white rounded-3xl p-10 shadow-xl shadow-slate-100 border border-slate-100">

            <!-- Foto & Nama Pembicara -->
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 mb-8">
                <div class="relative w-40 h-40 flex-shrink-0">
                    <div class="absolute inset-0 bg-indigo-500/10 rounded-full blur-xl scale-110"></div>
                    <div class="w-full h-full rounded-full overflow-hidden border-4 border-white shadow-lg relative z-10 bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center">
                        @if($fotoUrl)
                            <img src="{{ $fotoUrl }}"
                                 alt="{{ $workshop->pembicara }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        @endif
                        <div class="w-full h-full items-center justify-center text-white font-extrabold text-4xl {{ $fotoUrl ? 'hidden' : 'flex' }}">
                            {{ $inisial }}
                        </div>
                    </div>
                </div>

                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $workshop->pembicara }}</h1>
                    <p class="text-indigo-600 font-semibold mt-1">{{ $workshop->tema }}</p>
                </div>
            </div>

            <!-- Detail Informasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 border-t border-slate-100 pt-8">
                <div class="flex items-start gap-3">
                    <span class="text-xl">📍</span>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Lokasi</p>
                        <p class="text-sm font-medium text-slate-700 mt-0.5">{{ $workshop->lokasi }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="text-xl">📅</span>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal</p>
                        <p class="text-sm font-medium text-slate-700 mt-0.5">{{ \Carbon\Carbon::parse($workshop->tanggal)->format('d F Y') }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="text-xl">🎤</span>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pembicara</p>
                        <p class="text-sm font-medium text-slate-700 mt-0.5">{{ $workshop->pembicara }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="text-xl">🏢</span>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Penyelenggara</p>
                        <p class="text-sm font-medium text-slate-700 mt-0.5">{{ $workshop->penyelenggara }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>