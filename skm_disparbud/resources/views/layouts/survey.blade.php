<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SKM DISPARBUD')</title>
    <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow">
            <div class="max-w-4xl mx-auto px-6 py-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-600 via-pink-500 to-red-500 rounded flex items-center justify-center text-white font-bold">S</div>
                    <div>
                        <div class="font-bold">SKM DISPARBUD</div>
                        <div class="text-xs text-gray-500">Survei Kepuasan Masyarakat</div>
                    </div>
                </div>
                <a href="/" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-600 to-red-500 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-600 transition transform hover:scale-105 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto px-6 py-12">
            <header class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">@yield('header')</h1>
            </header>

            <main>
                @yield('content')
            </main>
        </div>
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
