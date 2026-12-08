<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SKM Disparbud - Survei Kepuasan Masyarakat</title>
        <meta name="description" content="Bantu kami meningkatkan layanan Dinas Pariwisata dan Kebudayaan dengan mengisi survei kepuasan masyarakat.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --color-primary: #9333ea;
                --color-secondary: #dc2626;
                --color-accent: #f43f5e;
            }
            body {
                font-family: 'Inter', system-ui, sans-serif;
            }
            .gradient-bg {
                background: linear-gradient(135deg, #9333ea 0%, #c026d3 50%, #dc2626 100%);
            }
            .hero-gradient {
                background: linear-gradient(135deg, #4c1d95 0%, #7c2d12 50%, #7f1d1d 100%);
            }
            .card-hover {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .card-hover:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            }
            .btn-primary {
                background: linear-gradient(135deg, #9333ea 0%, #dc2626 100%);
                transition: all 0.3s ease;
            }
            .btn-primary:hover {
                background: linear-gradient(135deg, #7c3aed 0%, #b91c1c 100%);
                transform: translateY(-2px);
                box-shadow: 0 10px 30px rgba(220, 38, 38, 0.4);
            }
            .btn-secondary {
                background: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.3);
                transition: all 0.3s ease;
            }
            .btn-secondary:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: translateY(-2px);
            }
            .feature-icon {
                background: linear-gradient(135deg, #9333ea 0%, #dc2626 100%);
            }
            .floating {
                animation: floating 3s ease-in-out infinite;
            }
            @keyframes floating {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            .glow {
                box-shadow: 0 0 60px rgba(220, 38, 38, 0.3);
            }
        </style>
    </head>
    <body class="bg-gray-50 dark:bg-gray-900 min-h-screen">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl feature-icon flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="font-bold text-xl text-gray-900 dark:text-white">SKM Disparbud</span>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative hero-gradient min-h-screen flex items-center overflow-hidden pt-16">
            <!-- Background decorations -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-600/30 rounded-full blur-3xl floating"></div>
                <div class="absolute top-1/2 -left-20 w-60 h-60 bg-red-500/25 rounded-full blur-3xl floating" style="animation-delay: 1s;"></div>
                <div class="absolute bottom-20 right-1/4 w-40 h-40 bg-rose-500/20 rounded-full blur-2xl floating" style="animation-delay: 2s;"></div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <!-- Text Content -->
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white/90 text-sm mb-6">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                            Survei Aktif
                        </div>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6">
                            Berikan
                            <span class="bg-gradient-to-r from-purple-400 via-pink-400 to-red-400 bg-clip-text text-transparent">
                                Masukan
                            </span>
                            Anda
                        </h1>
                        <p class="text-lg md:text-xl text-white/80 mb-8 max-w-xl mx-auto lg:mx-0">
                            Bantu kami meningkatkan layanan Dinas Pariwisata dan Kebudayaan melalui survei kepuasan masyarakat. Pendapat Anda sangat berarti!
                        </p>
                        <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                            <a href="{{ route('survey.form') }}" class="btn-primary px-8 py-4 text-lg font-semibold text-white rounded-xl flex items-center gap-3 w-full sm:w-auto justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                Isi Survei Sekarang
                            </a>
                            <a href="#cara-kerja" class="btn-secondary px-8 py-4 text-lg font-semibold text-white rounded-xl flex items-center gap-3 w-full sm:w-auto justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Pelajari Lebih Lanjut
                            </a>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/10">
                            <div class="text-center lg:text-left">
                                <div class="text-3xl font-bold text-white">2K+</div>
                                <div class="text-sm text-white/60">Responden</div>
                            </div>
                            <div class="text-center lg:text-left">
                                <div class="text-3xl font-bold text-white">98%</div>
                                <div class="text-sm text-white/60">Kepuasan</div>
                            </div>
                            <div class="text-center lg:text-left">
                                <div class="text-3xl font-bold text-white">5 Menit</div>
                                <div class="text-sm text-white/60">Waktu Pengisian</div>
                            </div>
                        </div>
                    </div>

                    <!-- Illustration -->
                    <div class="relative hidden lg:block">
                        <div class="relative glow rounded-3xl p-8 bg-white/5 backdrop-blur-sm border border-white/10">
                            <div class="space-y-4">
                                <!-- Survey card preview -->
                                <div class="bg-white rounded-2xl p-6 shadow-xl">
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-600 to-red-500 flex items-center justify-center text-white font-bold">
                                            1
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-800">Pertanyaan Umum</div>
                                            <div class="text-sm text-gray-500">Jawab pertanyaan singkat</div>
                                        </div>
                                    </div>
                                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full w-1/2 bg-gradient-to-r from-purple-600 to-red-500 rounded-full"></div>
                                    </div>
                                </div>
                                
                                <div class="bg-white rounded-2xl p-6 shadow-xl">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-violet-500 to-pink-500 flex items-center justify-center text-white font-bold">
                                            2
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-800">Saran & Masukan</div>
                                            <div class="text-sm text-gray-500">Sampaikan ide Anda</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wave divider -->
            <div class="absolute bottom-0 left-0 right-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" class="w-full h-auto">
                    <path fill="#F9FAFB" fill-opacity="1" d="M0,64L48,69.3C96,75,192,85,288,80C384,75,480,53,576,48C672,43,768,53,864,64C960,75,1056,85,1152,80C1248,75,1344,53,1392,42.7L1440,32L1440,120L1392,120C1344,120,1248,120,1152,120C1056,120,960,120,864,120C768,120,672,120,576,120C480,120,384,120,288,120C192,120,96,120,48,120L0,120Z"></path>
                </svg>
            </div>
        </section>

        <!-- Features Section -->
        <section id="cara-kerja" class="py-20 bg-gray-50 dark:bg-gray-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-4 py-1 text-sm font-medium text-red-600 bg-red-100 dark:bg-red-900/30 dark:text-red-400 rounded-full mb-4">Cara Kerja</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">Mengapa Survei Ini Penting?</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Masukan Anda membantu kami menyediakan layanan pariwisata dan kebudayaan yang lebih baik untuk masyarakat.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg card-hover">
                        <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Cepat & Mudah</h3>
                        <p class="text-gray-600 dark:text-gray-400">Hanya membutuhkan 5 menit untuk mengisi survei dengan pertanyaan yang sederhana.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg card-hover">
                        <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Anonim & Aman</h3>
                        <p class="text-gray-600 dark:text-gray-400">Identitas Anda dilindungi. Jawaban dikumpulkan secara anonim.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg card-hover">
                        <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Suara Anda Didengar</h3>
                        <p class="text-gray-600 dark:text-gray-400">Setiap masukan ditelaah untuk perbaikan layanan nyata.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg card-hover">
                        <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Hasil Transparan</h3>
                        <p class="text-gray-600 dark:text-gray-400">Laporan hasil survei dapat diakses oleh publik secara berkala.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Steps Section -->
        <section class="py-20 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-4 py-1 text-sm font-medium text-purple-600 bg-purple-100 dark:bg-purple-900/30 dark:text-purple-400 rounded-full mb-4">Langkah Mudah</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">2 Langkah Sederhana</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Ikuti langkah berikut untuk menyelesaikan survei kepuasan masyarakat.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <!-- Step 1 -->
                    <div class="relative">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-purple-600 to-red-500 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
                                1
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Pertanyaan Umum</h3>
                            <p class="text-gray-600 dark:text-gray-400">Jawab beberapa pertanyaan rating singkat mengenai destinasi wisata yang dikunjungi.</p>
                        </div>
                        <div class="hidden md:block absolute top-10 left-[65%] w-[70%] h-0.5 bg-gradient-to-r from-purple-400 to-red-400"></div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
                                2
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Saran & Masukan</h3>
                            <p class="text-gray-600 dark:text-gray-400">Silakan tuliskan kesan, pesan, kritik, saran, maupun keluh kesah Anda.</p>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="text-center mt-16">
                    <a href="{{ route('survey.form') }}" class="btn-primary inline-flex items-center gap-3 px-10 py-5 text-xl font-semibold text-white rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Mulai Isi Survei
                    </a>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-20 bg-gray-50 dark:bg-gray-900">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-4 py-1 text-sm font-medium text-rose-600 bg-rose-100 dark:bg-rose-900/30 dark:text-rose-400 rounded-full mb-4">FAQ</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">Pertanyaan Umum</h2>
                </div>

                <div class="space-y-4">
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Apakah data saya aman?</h3>
                        <p class="text-gray-600 dark:text-gray-400">Ya, semua data dikumpulkan secara anonim dan disimpan dengan aman sesuai standar keamanan data pemerintah.</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Berapa lama waktu pengisian survei?</h3>
                        <p class="text-gray-600 dark:text-gray-400">Survei ini hanya membutuhkan waktu sekitar 5 menit untuk diselesaikan.</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Siapa yang dapat mengisi survei?</h3>
                        <p class="text-gray-600 dark:text-gray-400">Semua masyarakat yang pernah menggunakan layanan Dinas Pariwisata dan Kebudayaan dapat mengisi survei ini.</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Bagaimana hasil survei digunakan?</h3>
                        <p class="text-gray-600 dark:text-gray-400">Hasil survei digunakan untuk evaluasi dan peningkatan kualitas layanan publik di bidang pariwisata dan kebudayaan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-3 gap-12">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl feature-icon flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="font-bold text-xl">SKM Disparbud</span>
                        </div>
                        <p class="text-gray-400 mb-6">Survei Kepuasan Masyarakat untuk Dinas Pariwisata dan Kebudayaan. Suara Anda adalah prioritas kami.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-lg mb-4">Tautan</h4>
                        <ul class="space-y-3 text-gray-400">
                            <li><a href="{{ route('survey.form') }}" class="hover:text-white transition">Isi Survei</a></li>
                            <li><a href="#cara-kerja" class="hover:text-white transition">Cara Kerja</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-lg mb-4">Kontak</h4>
                        <ul class="space-y-3 text-gray-400">
                            <li class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Dinas Pariwisata dan Kebudayaan
                            </li>
                            <li class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                disparbud@example.go.id
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500">
                    <p>&copy; {{ date('Y') }} Dinas Pariwisata dan Kebudayaan. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
