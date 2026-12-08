<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Petugas - SKM Wisata Jepara')</title>
    <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-slate-100 text-gray-800">
    <div class="min-h-screen">
        <!-- Mobile topbar -->
        <div class="md:hidden bg-white shadow px-4 py-2 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="p-2 rounded hover:bg-gray-100" aria-label="Toggle sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="font-bold text-blue-800">PORTAL PETUGAS</div>
            </div>
        </div>

        <!-- Sidebar Petugas -->
        <aside id="sidebar" class="w-72 bg-white shadow-lg border-r border-slate-200 fixed left-0 top-0 h-screen overflow-auto transform -translate-x-full md:translate-x-0 transition-transform flex flex-col z-30">
            <div class="p-5 flex items-center gap-3 border-b border-blue-800 bg-blue-700 text-white">
                <div class="w-10 h-10 bg-blue-800 rounded-lg flex items-center justify-center font-bold text-lg shadow-sm">
                    P
                </div>
                <div>
                    <div class="font-bold text-base tracking-tight">WISATA JEPARA</div>
                    <div class="text-xs text-blue-100 font-medium">Portal Petugas Pelayanan</div>
                </div>
            </div>

            @auth
            <div class="px-5 py-3.5 bg-blue-50/70 border-b border-blue-100 flex items-center justify-between">
                <div class="truncate mr-2">
                    <div class="text-[10px] text-blue-600 uppercase tracking-wider font-bold">Petugas Aktif</div>
                    <div class="font-semibold text-gray-800 truncate text-xs">{{ auth()->user()->name }}</div>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-600 text-white shadow-sm">
                    PETUGAS
                </span>
            </div>
            @endauth

            <nav class="p-4 space-y-1">
                <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-3 py-2.5 px-3 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition {{ request()->routeIs('petugas.dashboard') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5L12 3l9 6.5V21a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1V9.5z" />
                    </svg>
                    Dashboard Petugas
                </a>

                <a href="{{ route('survey.form') }}" target="_blank" class="flex items-center gap-3 py-2.5 px-3 rounded-lg hover:bg-emerald-50 hover:text-emerald-700 transition text-gray-700 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Input Survei Baru</span>
                    <span class="ml-auto text-[10px] bg-emerald-100 text-emerald-800 font-semibold px-1.5 py-0.5 rounded">Form</span>
                </a>

                <a href="{{ route('petugas.respondent.index') }}" class="flex items-center gap-3 py-2.5 px-3 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition {{ request()->is('petugas/respondent*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20H4v-2a4 4 0 014-4h1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    Data Responden
                </a>

                <a href="{{ route('petugas.saran.index') }}" class="flex items-center gap-3 py-2.5 px-3 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition {{ request()->is('petugas/saran*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Kritik & Saran
                </a>

                <a href="{{ route('petugas.laporan.index') }}" class="flex items-center gap-3 py-2.5 px-3 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition {{ request()->is('petugas/laporan*') ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Laporan SKM
                </a>
            </nav>

            <div class="mt-auto p-4 border-t border-slate-200">
                @auth
                @if(auth()->check() && auth()->user()->isAdmin())
                <div class="mb-2 p-2 bg-slate-100 rounded-lg border border-slate-200">
                    <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-800 font-bold hover:text-blue-700 hover:underline flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Panel Admin
                    </a>
                </div>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 py-2.5 px-3 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700 font-medium transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
                @endauth
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 p-6 md:ml-72">
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-6 mb-6 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">@yield('header')</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Sistem Informasi Survei Kepuasan Masyarakat Destinasi Wisata</p>
                </div>
                <div class="mt-3 sm:mt-0 flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Petugas Online: {{ auth()->user()->name }}
                    </span>
                </div>
            </header>

            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-40 hidden md:hidden z-20" onclick="toggleSidebar()"></div>
    <div id="toast" class="fixed bottom-6 right-6 hidden" role="status" aria-live="polite"></div>

    <script>
    function toggleSidebar(){
        const sb = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if(sb.classList.contains('-translate-x-full')){
            sb.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        } else {
            sb.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    }

    function showToast(message, type='success', duration=3500){
        const t = document.getElementById('toast');
        t.textContent = message;
        t.classList.remove('hidden','success','error');
        t.classList.add(type);
        void t.offsetWidth;
        t.classList.add('show');
        setTimeout(()=>{ t.classList.remove('show'); setTimeout(()=>t.classList.add('hidden'),300); }, duration);
    }

    document.addEventListener('DOMContentLoaded', function(){
        const flashSuccess = @json(session('success'));
        if(flashSuccess) showToast(flashSuccess, 'success');
        const flashError = @json(session('error'));
        if(flashError) showToast(flashError, 'error');
    });
    </script>
</body>
</html>
