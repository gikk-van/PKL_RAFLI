<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') - SKM Destinasi Wisata Jepara</title>
    <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4 antialiased text-slate-800">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-7">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-lg bg-blue-700 flex items-center justify-center text-white shadow-sm font-bold text-lg">
                        W
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-slate-900 tracking-tight leading-tight">WISATA JEPARA</h1>
                        <p class="text-xs text-slate-500 font-medium">Sistem Informasi Survei Kepuasan Masyarakat</p>
                    </div>
                </div>
                @yield('content')
            </div>
        </div>
        <p class="text-center text-xs text-slate-400 mt-5">
            &copy; {{ date('Y') }} Dinas Pariwisata dan Kebudayaan Kabupaten Jepara
        </p>
    </div>
</body>
</html>
