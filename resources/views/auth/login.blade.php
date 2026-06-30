<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Workshop IT</title>
    <!-- Menggunakan Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="h-screen w-full flex items-center justify-center bg-cover bg-center" 
      style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80');">

    <div class="absolute inset-0 bg-blue-900/30 backdrop-blur-xs"></div>

    <div class="relative bg-white/95 p-8 rounded-2xl shadow-2xl w-full max-w-md border border-white/20">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-extrabold text-blue-950 flex justify-center items-center gap-1">
                Login<span class="text-blue-500 text-sm">IT</span>
            </h2>
        </div>

        <!-- Notifikasi Error Login -->
        @if($errors->has('username'))
            <div class="bg-red-50 text-red-600 p-3 rounded-xl text-sm mb-4 border border-red-200">
                {{ $errors->first('username') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4" autocomplete="off">
            @csrf
            
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Username / Email</label>
                <input type="text" 
                       name="username" 
                       value="{{ old('username') }}" 
                       required
                       autocomplete="username"
                       placeholder="Masukkan username atau email"
                       class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Password</label>
                <input type="password" 
                       name="password" 
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-blue-500 text-sm">
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-md transition duration-200 cursor-pointer">
                Login
            </button>
        </form>

        <div class="text-center mt-6 pt-4 border-t border-gray-100">
            <p class="text-xs text-gray-400">Sistem Informasi Manajemen | UAS Project</p>
            <a href="{{ route('frontend.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>