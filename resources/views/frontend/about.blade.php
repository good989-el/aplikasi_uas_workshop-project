<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me - Workshop IT</title>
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
    <main class="max-w-5xl mx-auto px-6 py-12 w-full flex-grow">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
            
            <!-- LEFT COLUMN: PHOTO & CONTACT -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-100 text-center">
                <div class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-blue-100 mb-4 bg-gray-200">
                    <!-- Ganti src dengan foto formal atau avatar Anda sendiri -->
                    <img src="{{ asset('asset/image/eldo.jpg') }}" alt="Profile Photo" class="w-full h-full object-cover">
                </div>
                <h2 class="text-xl font-bold text-gray-900">Nama Lengkap Anda</h2>
                <p class="text-sm text-blue-600 font-medium mb-4">Eldorado Sinaga</p>
                <p class="text-sm text-blue-600 font-medium mb-4">Web Developer & Programmer</p>
                
                <hr class="border-gray-100 my-4">
                
                <!-- Contact Info List -->
                <div class="text-left space-y-3 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0l-7.5-4.615a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <span>eldoradosinaga@gmail.com / monthelasinaga@gmail.com</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: BIO & SKILLS -->
            <div class="md:col-span-2 space-y-6">
                
                <!-- Biography Card -->
                <div class="bg-white p-8 rounded-2xl shadow-xs border border-gray-100">
                    <h3 class="text-2xl font-black text-gray-900 mb-4 tracking-tight">About Me</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Saya adalah seorang web developer dan programmer yang berfokus pada pengembangan aplikasi berbasis web yang efisien, aman, dan mudah digunakan. Memiliki ketertarikan kuat dalam manajemen basis data serta integrasi arsitektur sistem backend.
                    </p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Terbiasa memecahkan masalah teknis secara mandiri, mengoptimalkan query database, serta menyelaraskan antarmuka pengguna agar fungsional untuk mendukung operasional bisnis digital maupun kebutuhan akademis.
                    </p>
                </div>

                <!-- Professional Skills Card -->
                <div class="bg-white p-8 rounded-2xl shadow-xs border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Technical Skills</h3>
                    
                    <div class="space-y-4">
                        <!-- Skill 1 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-semibold text-gray-700">Laravel Framework</span>
                                <span class="text-gray-500 font-medium">85%</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full" style="width: 85%"></div>
                            </div>
                        </div>

                        <!-- Skill 2 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-semibold text-gray-700">MySQL / SQLite Database</span>
                                <span class="text-gray-500 font-medium">80%</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full" style="width: 80%"></div>
                            </div>
                        </div>

                        <!-- Skill 3 -->
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-semibold text-gray-700">Tailwind CSS / HTML5</span>
                                <span class="text-gray-500 font-medium">90%</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full" style="width: 90%"></div>
                            </div>
                        </div>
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