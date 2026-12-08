<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SKM Destinasi Wisata Jepara - Survei Kepuasan Masyarakat</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
            }
            .card-hover {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }
            .card-hover:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
            }
        </style>
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased min-h-screen">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-700 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                            W
                        </div>
                        <div>
                            <span class="font-bold text-lg text-slate-900 tracking-tight">WISATA JEPARA</span>
                            <span class="hidden sm:inline-block text-xs text-slate-400 font-medium ml-2">Survei Kepuasan Masyarakat</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 hover:text-blue-700 transition">
                            Login Petugas &amp; Admin
                        </a>
                        <a href="{{ route('survey.form') }}" class="px-4 py-2 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition">
                            Isi Survei
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative bg-slate-900 text-white pt-24 pb-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
                <div class="grid lg:grid-cols-12 gap-12 items-center">
                    <!-- Text Content -->
                    <div class="lg:col-span-7 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-slate-300 text-xs font-medium mb-6">
                            <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                            Survei Kepuasan Resmi &bull; Permenpan-RB No. 14/2017
                        </div>
                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white leading-tight mb-5 tracking-tight">
                            Evaluasi &amp; Tingkatkan Mutu Pelayanan Destinasi Wisata Jepara
                        </h1>
                        <p class="text-base sm:text-lg text-slate-300 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                            Partisipasi Anda sebagai wisatawan sangat berharga bagi Pemerintah Kabupaten Jepara untuk terus meningkatkan kebersihan, fasilitas, keamanan, dan keramahan destinasi wisata daerah.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center gap-3 justify-center lg:justify-start">
                            <a href="{{ route('survey.form') }}" class="w-full sm:w-auto px-6 py-3.5 text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition inline-flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                Mulai Isi Kuesioner Sekarang
                            </a>
                            <a href="#cara-kerja" class="w-full sm:w-auto px-6 py-3.5 text-sm font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-lg transition inline-flex items-center justify-center gap-2">
                                Panduan Survei
                            </a>
                        </div>
                    </div>

                    <!-- Right Info Panel -->
                    <div class="lg:col-span-5">
                        <div class="bg-slate-800/80 border border-slate-700 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-4 pb-2 border-b border-slate-700">
                                Informasi Pengukuran SKM
                            </h3>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold text-sm shrink-0">
                                        1
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-white">Objektif &amp; Rahasia</div>
                                        <div class="text-xs text-slate-300 mt-0.5">Seluruh identitas dan penilaian pengunjung dijamin kerahasiaannya.</div>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold text-sm shrink-0">
                                        2
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-white">Singkat &amp; Terstandar</div>
                                        <div class="text-xs text-slate-300 mt-0.5">Kuesioner disusun sesuai 9 unsur pelayanan Permenpan-RB RI.</div>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold text-sm shrink-0">
                                        3
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-white">Output Terintegrasi</div>
                                        <div class="text-xs text-slate-300 mt-0.5">Data langsung direkapitulasi secara otomatis menjadi Indeks Kepuasan Masyarakat.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features / Alur Survei -->
        <section id="cara-kerja" class="py-20 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-full mb-3 uppercase tracking-wider">
                        Alur Pengisian
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Langkah Mudah Mengisi Survei</h2>
                    <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto mt-2">Hanya membutuhkan waktu 3-5 menit untuk menyampaikan evaluasi Anda.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                    <!-- Step 1 -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-center card-hover">
                        <div class="w-12 h-12 mx-auto mb-4 rounded-lg bg-blue-700 text-white font-extrabold text-lg flex items-center justify-center shadow-sm">
                            1
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-2">Pilih Destinasi</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pilih nama destinasi wisata di Kabupaten Jepara yang baru saja Anda kunjungi dan lengkapi data profil singkat.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-center card-hover">
                        <div class="w-12 h-12 mx-auto mb-4 rounded-lg bg-blue-700 text-white font-extrabold text-lg flex items-center justify-center shadow-sm">
                            2
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-2">Jawab Kuesioner</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Berikan penilaian pada setiap unsur pelayanan mulai dari Sangat Tidak Puas hingga Sangat Puas secara objektif.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-center card-hover">
                        <div class="w-12 h-12 mx-auto mb-4 rounded-lg bg-blue-700 text-white font-extrabold text-lg flex items-center justify-center shadow-sm">
                            3
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mb-2">Kritik &amp; Saran</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Tuliskan saran perbaikan konkret agar pengelola dan dinas terkait dapat menindaklanjuti secara langsung.
                        </p>
                    </div>
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('survey.form') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                        Buka Formulir Survei &rarr;
                    </a>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-16 bg-slate-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
                </div>

                <div class="space-y-3">
                    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-1">Apakah data responden saya aman?</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Ya, pengisian kuesioner dapat dilakukan secara anonim dan seluruh data hanya digunakan untuk kepentingan evaluasi peningkatan mutu layanan pariwisata.</p>
                    </div>
                    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-1">Siapa yang mengelola survei ini?</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Survei ini diselenggarakan dan dikelola langsung oleh Dinas Pariwisata dan Kebudayaan Kabupaten Jepara.</p>
                    </div>
                    <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-1">Apakah hasil survei dapat diakses?</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Ya, hasil rekapitulasi nilai Indeks Kepuasan Masyarakat (IKM) dicetak dan dilaporkan secara berkala dalam dokumen resmi dinas.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800 text-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 pb-6 border-b border-slate-800 text-center md:text-left">
                    <div>
                        <div class="font-bold text-sm text-white mb-1">Pemerintah Kabupaten Jepara</div>
                        <div>Dinas Pariwisata dan Kebudayaan</div>
                    </div>
                    <div>
                        Jl. Alun-alun No. 1 Jepara, Jawa Tengah &bull; Telp: (0291) 591234
                    </div>
                </div>
                <div class="pt-6 text-center text-slate-500">
                    &copy; {{ date('Y') }} Sistem Informasi Survei Kepuasan Masyarakat (SKM) Destinasi Wisata Jepara.
                </div>
            </div>
        </footer>
    </body>
</html>
