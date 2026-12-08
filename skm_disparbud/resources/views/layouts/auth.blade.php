<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') - SKM DISPARBUD</title>
    <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        /* subtle background animation */
        .bg-animated{
            background: linear-gradient(135deg,#0ea5e9 0%, #6366f1 50%, #10b981 100%);
            background-size: 400% 400%;
            animation: gradientBG 8s ease infinite;
        }
        @keyframes gradientBG{
            0%{background-position:0% 50%}
            50%{background-position:100% 50%}
            100%{background-position:0% 50%}
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center auth">
    <div class="absolute inset-0 bg-animated opacity-20 pointer-events-none"></div>
    <div class="relative z-10 w-full max-w-md p-6">
        <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="auth-brand-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" fill="#ffffff" />
                            <path d="M4 20c0-2.21 3.58-4 8-4s8 1.79 8 4v1H4v-1z" fill="#ffffff" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl auth-brand-title">DISPARBUD - SKM</h1>
                        <p class="text-sm text-gray-500">@yield('title', 'Login Admin')</p>
                    </div>
                </div>
                @yield('content')
            </div>
        </div>
        <p class="text-center text-xs text-gray-400 mt-4">© {{ date('Y') }} Dinas Pariwisata dan Kebudayaan</p>
    </div>
</body>
</html>
