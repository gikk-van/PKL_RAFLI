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
        <!-- Mobile topbar -->
        <div class="md:hidden bg-white shadow px-4 py-2 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="p-2 rounded hover:bg-gray-100 icon-btn" aria-label="Toggle sidebar">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="font-bold">DISPARBUD</div>
            </div>
            <div></div>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 bg-white shadow-md border-r fixed left-0 top-0 h-screen overflow-auto transform -translate-x-full md:translate-x-0 transition-transform flex flex-col">
            <div class="p-6 flex items-center gap-3 border-b">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-600 via-pink-500 to-red-500 rounded flex items-center justify-center text-white">S</div>
                <div>
                    <div class="font-bold">DISPARBUD</div>
                    <div class="text-xs text-gray-500">SKM Dashboard</div>
                </div>
            </div>
            <nav class="p-4">
                <div class="h-px bg-gray-300 w-full mb-3 rounded"></div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn {{ request()->routeIs('admin.dashboard') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5L12 3l9 6.5V21a1 1 0 01-1 1h-5v-7H9v7H4a1 1 0 01-1-1V9.5z" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.unsur.index') }}" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn {{ request()->is('admin/unsur*') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2V7zM14 7a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V7zM3 16a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3zM14 16a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z" />
                    </svg>
                    Unsur SKM
                </a>
                <a href="{{ route('admin.destination.index') }}" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn {{ request()->is('admin/destination*') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Destinasi Wisata
                </a>
                <a href="{{ route('admin.question.index') }}" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn {{ request()->is('admin/question*') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.227 9.977a3 3 0 114.546 3.046c-.362.44-.695.9-.957 1.368-.28.5-.49 1.02-.59 1.504-.06.286-.08.562-.08.793" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Pertanyaan
                </a>
                <a href="{{ route('admin.respondent.index', []) }}" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn {{ request()->is('admin/respondent*') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20H4v-2a4 4 0 014-4h1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    Responden
                </a>
                <a href="{{ route('admin.saran.index') }}" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn {{ request()->is('admin/saran*') ? 'sidebar-active font-semibold' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Kritik & Saran
                </a>
            </nav>
            <div class="mt-auto p-4">
                <div class="h-px bg-gray-300 w-full mb-3 rounded"></div>
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 py-2 px-3 rounded hover:bg-gray-100 icon-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21V3h12v18H3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12h-8" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9l3 3-3 3" />
                        </svg>
                        Logout
                    </button>
                </form>
                @endauth
            </div>
        </aside>

        <div class="flex-1 p-6 md:ml-72">
            <header class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-semibold">@yield('header')</h1>
                <div class="flex items-center gap-3">
                </div>
            </header>

            <main>
                @yield('content')
            </main>
        </div>
    </div>
    
    {{-- Global delete confirmation modal (reusable) --}}
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-40 hidden md:hidden" onclick="toggleSidebar()"></div>

    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded shadow-lg w-11/12 max-w-md p-6">
            <h3 class="font-semibold text-lg mb-2">Konfirmasi Hapus</h3>
            <p class="mb-4">Yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end gap-2">
                <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 rounded font-semibold">Batal</button>
                <button onclick="confirmDeleteNow()" class="px-4 py-2 bg-red-600 text-white rounded font-semibold">Hapus</button>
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
        // force reflow for transition
        void t.offsetWidth;
        t.classList.add('show');
        setTimeout(()=>{ t.classList.remove('show'); setTimeout(()=>t.classList.add('hidden'),300); }, duration);
    }

    // flash message
    document.addEventListener('DOMContentLoaded', function(){
        const flash = @json(session('success'));
        if(flash) showToast(flash);
    });
    </script>
</body>
</html>
