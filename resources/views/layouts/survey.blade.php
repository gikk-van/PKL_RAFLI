<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SKM Destinasi Wisata Jepara')</title>
    <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-700 rounded-lg flex items-center justify-center text-white font-bold text-lg shadow-sm">
                        W
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 tracking-tight">WISATA JEPARA</div>
                        <div class="text-xs text-slate-500 font-medium">Survei Kepuasan Masyarakat (SKM)</div>
                    </div>
                </div>
                <a href="/" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-xs rounded-lg transition border border-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Beranda
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">@yield('header')</h1>
            </div>

            <main>
                @yield('content')
            </main>
        </div>

        <!-- Footer -->
        <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Dinas Pariwisata dan Kebudayaan Kabupaten Jepara &bull; Hak Cipta Dilindungi
        </footer>
    </div>

    <div id="toast" class="fixed bottom-6 right-6 hidden" role="status" aria-live="polite"></div>

    <script>
    function showToast(message, type='success', duration=3500){
        const t = document.getElementById('toast');
        t.textContent = message;
        t.classList.remove('hidden','success','error');
        t.classList.add(type);
        void t.offsetWidth;
        t.classList.add('show');
        setTimeout(() => t.classList.add('hidden'), duration);
    }
    </script>
</body>
</html>
