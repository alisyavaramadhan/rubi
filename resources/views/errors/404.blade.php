<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>404 - Halaman Tidak Ditemukan</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .grainy-bg { background-image: url("https://grainy-gradients.vercel.app/noise.svg"); opacity: 0.05; }
        </style>
    </head>
    <body class="antialiased bg-slate-50 relative overflow-hidden h-screen flex items-center justify-center">
        
        
        <div class="absolute inset-0 grainy-bg pointer-events-none z-10"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

        <div class="relative z-20 text-center max-w-lg mx-auto px-6">
            <h1 class="text-9xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 mb-4">
                404
            </h1>
            <h2 class="text-3xl font-bold text-slate-900 mb-4 tracking-tight">Halaman Hilang?</h2>
            <p class="text-slate-500 text-lg mb-8 leading-relaxed">
                Ups! Sepertinya halaman yang kamu cari sudah dihapus atau tidak pernah ada. Jangan khawatir, mari kembali ke jalan yang benar.
            </p>
            
            <div class="flex items-center justify-center gap-4">
                <a href="{{ url('/') }}" class="px-8 py-3 bg-slate-900 text-white font-bold rounded-xl shadow-lg hover:bg-slate-800 transition transform hover:-translate-y-1">
                    Ke Beranda
                </a>
                <button onclick="history.back()" class="px-8 py-3 bg-white text-slate-700 border border-slate-200 font-bold rounded-xl hover:bg-slate-50 transition">
                    Kembali
                </button>
            </div>
        </div>

        
        <div class="absolute bottom-8 text-slate-400 text-xs font-medium">
            &copy; {{ date('Y') }} RUBI Forum
        </div>
    </body>
</html>