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
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen">
        <!-- Mobile topbar -->
        <div class="md:hidden bg-white shadow-sm border-b px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-slate-100 text-slate-700" aria-label="Toggle sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="font-bold text-slate-900 tracking-tight">WISATA JEPARA</div>
            </div>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 bg-white shadow-sm border-r border-slate-200 fixed left-0 top-0 h-screen overflow-auto transform -translate-x-full md:translate-x-0 transition-transform flex flex-col z-30">
            <div class="p-5 flex items-center gap-3 border-b border-slate-100">
                <div class="w-10 h-10 bg-slate-900 rounded-lg flex items-center justify-center text-white font-extrabold text-base shadow-sm">
                    W
                </div>
                <div>
                    <div class="font-bold text-slate-900 text-sm tracking-tight">WISATA JEPARA</div>
                    <div class="text-xs text-blue-600 font-semibold">Panel Administrator</div>
                </div>
            </div>

            @auth
            <div class="px-5 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="truncate mr-2">
                    <div class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Admin Aktif</div>
                    <div class="font-semibold text-slate-800 truncate text-xs">{{ auth()->user()->name }}</div>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-800 text-white">
                    ADMIN
                </span>
            </div>
            @endauth

            <nav class="p-4 flex-1 space-y-1">
                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->routeIs('admin.dashboard') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5L12 3l9 6.5V21a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1V9.5z" />
                    </svg>
                    Dashboard
                </a>

                {{-- Grup: Konfigurasi --}}
                <div class="pt-3 pb-1">
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold px-3 mb-1">Konfigurasi</p>

                    <a href="{{ route('admin.unsur.index') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->is('admin/unsur*') ? 'sidebar-active font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        Unsur SKM
                    </a>

                    <a href="{{ route('admin.question.index') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->is('admin/question*') ? 'sidebar-active font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.227 9.977a3 3 0 114.546 3.046c-.362.44-.695.9-.957 1.368-.28.5-.49 1.02-.59 1.504-.06.286-.08.562-.08.793" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Pertanyaan Kuesioner
                    </a>

                    <a href="{{ route('admin.destination.index') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->is('admin/destination*') ? 'sidebar-active font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Destinasi Wisata
                    </a>
                </div>

                {{-- Grup: Data Survei --}}
                <div class="pt-3 pb-1">
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold px-3 mb-1">Data Survei</p>

                    <a href="{{ route('admin.respondent.index') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->is('admin/respondent*') ? 'sidebar-active font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20H4v-2a4 4 0 014-4h1" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                        Data Responden
                    </a>

                    <a href="{{ route('admin.saran.index') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->is('admin/saran*') ? 'sidebar-active font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        Kritik &amp; Saran
                    </a>
                </div>

                {{-- Grup: Laporan --}}
                <div class="pt-3 pb-1">
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold px-3 mb-1">Laporan Resmi</p>

                    <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-3 py-2 px-3 rounded-lg hover:bg-slate-100 text-slate-700 transition {{ request()->is('admin/laporan*') ? 'sidebar-active font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Laporan Hasil SKM
                    </a>
                </div>

                <div class="pt-3 border-t border-slate-200 mt-2">
                    <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-2 py-2 px-3 rounded-lg hover:bg-slate-100 text-blue-700 text-xs font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Portal Petugas &rarr;
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-slate-200">
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 py-2 px-3 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 text-sm font-medium transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
                @endauth
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 p-6 md:ml-72">
            <header class="flex items-center justify-between mb-6 pb-4 border-b border-slate-200">
                <h1 class="text-2xl font-bold text-slate-900">@yield('header')</h1>
            </header>

            <main>
                @yield('content')
            </main>
        </div>
    </div>
    
    {{-- Global delete confirmation modal --}}
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900 bg-opacity-40 hidden md:hidden z-20" onclick="toggleSidebar()"></div>

    <div id="deleteModal" class="fixed inset-0 bg-slate-900 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-xl shadow-xl w-11/12 max-w-md p-6 border border-slate-200">
            <h3 class="font-bold text-lg text-slate-900 mb-2">Konfirmasi Hapus</h3>
            <p class="text-slate-600 text-sm mb-5">Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end gap-2">
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">Batal</button>
                <button onclick="confirmDeleteNow()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">Hapus</button>
            </div>
        </div>
    </div>

    <div id="toast" class="fixed bottom-6 right-6 hidden" role="status" aria-live="polite"></div>

    <script>
    window.currentDeleteForm = window.currentDeleteForm || null;
    function openDeleteModal(btn){
        window.currentDeleteForm = btn.closest('form');
        document.getElementById('deleteModal').classList.remove('hidden');
    }
    function closeDeleteModal(){
        window.currentDeleteForm = null;
        document.getElementById('deleteModal').classList.add('hidden');
    }
    function confirmDeleteNow(){
        if(window.currentDeleteForm) window.currentDeleteForm.submit();
    }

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
        setTimeout(()=>{ t.classList.remove('show'); setTimeout(()=>t.classList.add('hidden'),250); }, duration);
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
