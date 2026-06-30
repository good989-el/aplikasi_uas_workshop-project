<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Workshop IT</title>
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
        <div class="text-center mb-12">
            <div class="inline-flex p-3 bg-blue-50 rounded-2xl text-blue-600 mb-4 shadow-xs">
                <!-- Icon Phone -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v1.75Z" />
                </svg>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">Get In Touch</h1>
            <p class="text-gray-500 max-w-md mx-auto text-sm leading-relaxed">Hubungi saya melalui formulir di bawah ini, atau kunjungi lokasi kantor kami melalui peta operasional.</p>
        </div>

        <!-- TWO COLUMNS GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-stretch">
            
            <!-- LEFT COLUMN: CONTACT FORM & INFO (3 Cols) -->
            <div class="lg:col-span-3 space-y-6 flex flex-col justify-between">
                <div class="bg-white p-8 rounded-2xl shadow-xs border border-gray-100 h-full">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Kirim Pesan</h3>
                    
                    <form action="#" method="POST" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Nama Lengkap</label>
                                <input type="text" required placeholder="misal : eldo" class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Alamat Email</label>
                                <input type="email" required placeholder="misal : eldo@gmail.com" class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Subjek</label>
                            <input type="text" required placeholder="misal : Colaborations" class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Isi Pesan</label>
                            <textarea rows="4" required placeholder="Ketikkan pesan Anda di sini..." class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-md transition duration-200 cursor-pointer">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- RIGHT COLUMN: GOOGLE MAPS & QUICK DETAILS (2 Cols) -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                
                <!-- Quick Info Text Card -->
                <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="p-2 bg-green-50 text-green-600 rounded-lg text-sm font-bold">WhatsApp</span>
                        <span class="text-sm font-semibold text-gray-800">+62 813 1972 7115</span>
                    </div>
                </div>

                <!-- Google Maps Card -->
                <div class="bg-white p-4 rounded-2xl shadow-xs border border-gray-100 flex-grow min-h-[300px] overflow-hidden relative">
                    <!-- Google Maps Embed iFrame (Default: Jakarta, Indonesia) -->
                    <iframe
                        class="w-full h-full rounded-xl border-0 min-h-[280px]"
                        src="https://www.google.com/maps?q=Jakarta,Indonesia&output=embed"
                        width="100%"
                        height="300"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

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