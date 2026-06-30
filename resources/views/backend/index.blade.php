<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Workshop IT</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 flex h-screen font-sans">

    <!-- SIDEBAR KIRI (Gaya SKOTE - Gelap) -->
    <div class="w-64 bg-slate-900 text-slate-400 flex flex-col justify-between shadow-lg">
        <div>
            <div class="p-6 text-white font-bold text-xl tracking-wider border-b border-slate-800 flex items-center space-x-2">
                <span class="text-blue-500">❖</span> <span>SKOTE IT</span>
            </div>
            <div class="px-4 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Menu Utama</div>
            <nav class="px-2 space-y-1">
                <a href="{{ route('workshop.index') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-600 text-white rounded-xl font-medium transition">
                    <span>📅</span> <span>Data Workshop</span>
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-800 rounded-lg transition">
                    🚪 Sign Out
                </button>
            </form>
        </div>
    </div>

    <!-- AREA KONTEN KANAN -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- TOPBAR -->
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center">
            <h1 class="text-sm font-bold text-gray-500 tracking-wide uppercase">Dashboard / <span class="text-gray-800">Data Workshop</span></h1>
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold text-xs shadow-inner">AD</div>
                <span class="text-sm font-semibold text-gray-700">Admin Workshop</span>
            </div>
        </header>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 overflow-y-auto p-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Tabel Manajemen Workshop IT</h3>
                    <div class="flex space-x-2">
                        <a href="{{ route('workshop.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-sm font-semibold hover:bg-blue-700 shadow-sm transition">
                            + Tambah Data
                        </a>
                        <a href="{{ route('workshop.export_pdf') }}" class="px-4 py-2 bg-gray-800 text-white rounded-xl text-sm font-semibold hover:bg-gray-900 shadow-sm transition">
                            📄 PDF
                        </a>
                    </div>
                </div>

                <!-- TABEL DATA -->
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-semibold">
                                <th class="p-4 w-12 text-center">No</th>
                                <th class="p-4">Banner</th>
                                <th class="p-4">Tema Workshop</th>
                                <th class="p-4">Pembicara</th>
                                <th class="p-4">Lokasi</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse($workshops as $index => $row)
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="p-4 text-center font-medium text-gray-400">{{ $index + 1 }}</td>
                                    <td class="p-4">
                                        <img src="{{ $row->gambar ? asset('storage/'.$row->gambar) : 'https://via.placeholder.com/50' }}" 
                                             class="w-10 h-10 rounded-lg object-cover border border-gray-200">
                                    </td>
                                    <td class="p-4 font-semibold text-gray-900">{{ $row->tema }}</td>
                                    <td class="p-4 text-blue-600 font-medium">{{ $row->pembicara }}</td>
                                    <td class="p-4">{{ $row->lokasi }}</td>
                                    <td class="p-4">{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                                    <td class="p-4 text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            <!-- Menggunakan $row->getKey() untuk bypass nama primary key -->
                                            <a href="{{ route('workshop.edit', $row->getKey()) }}" class="px-3 py-1.5 bg-emerald-500 text-white rounded-lg text-xs font-bold hover:bg-emerald-600 transition">Edit</a>
                                            
                                            <form action="{{ route('workshop.destroy', $row->getKey()) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 bg-rose-500 text-white rounded-lg text-xs font-bold hover:bg-rose-600 transition">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-gray-400 bg-gray-50/30">Belum ada data workshop. Silakan tambah data baru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>