@extends('layouts.petugas')

@section('title', 'Dashboard Petugas - SKM Wisata Jepara')

@section('header', 'Dashboard Petugas Pelayanan')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner Petugas -->
    <div class="bg-slate-900 rounded-xl p-6 text-white shadow-sm border border-slate-800">
        <div class="max-w-2xl">
            <span class="inline-block px-3 py-1 bg-slate-800 border border-slate-700 rounded-full text-xs font-semibold mb-3 text-slate-300">
                Portal Operasional Petugas Wisata
            </span>
            <h2 class="text-2xl font-bold mb-2">Selamat Bertugas, {{ auth()->user()->name }}</h2>
            <p class="text-slate-300 text-sm leading-relaxed mb-5">
                Sebagai Petugas Pelayanan, Anda dapat membantu pengunjung destinasi wisata mengisi survei kepuasan secara langsung, memantau data responden, serta mengunduh laporan rekapitulasi nilai SKM.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('survey.form') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buka Form Survei Pengunjung
                </a>
                <a href="{{ route('petugas.respondent.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm rounded-lg border border-slate-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Lihat Data Responden
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Stat 1 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Responden</p>
                    <h3 class="text-3xl font-extrabold text-slate-800 mt-1">{{ number_format($totalRespondents) }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20H4v-2a4 4 0 014-4h1" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3">Keseluruhan survei terdata</p>
        </div>

        <!-- Stat 2 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Responden Hari Ini</p>
                    <h3 class="text-3xl font-extrabold text-emerald-600 mt-1">{{ number_format($todayRespondents) }}</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3">Pengisian survei hari ini</p>
        </div>

        <!-- Stat 3 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Responden Bulan Ini</p>
                    <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">{{ number_format($monthRespondents) }}</h3>
                </div>
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3">Bulan {{ date('F Y') }}</p>
        </div>

        <!-- Stat 4 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kritik & Saran</p>
                    <h3 class="text-3xl font-extrabold text-amber-600 mt-1">{{ number_format($totalSaran) }}</h3>
                </div>
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3">Masukan dari pengunjung</p>
        </div>
    </div>

    <!-- Quick Action / SOP Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('survey.form') }}" target="_blank" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-start gap-4 group">
            <div class="p-3 bg-blue-100 text-blue-700 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-gray-800 group-hover:text-blue-600 transition">Input Survei</h4>
                <p class="text-xs text-gray-500 mt-1">Buka kuesioner untuk memandu pengunjung.</p>
            </div>
        </a>

        <a href="{{ route('petugas.respondent.index') }}" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-start gap-4 group">
            <div class="p-3 bg-indigo-100 text-indigo-700 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-gray-800 group-hover:text-indigo-600 transition">Data Responden</h4>
                <p class="text-xs text-gray-500 mt-1">Lihat detail responden dan skor penilaian.</p>
            </div>
        </a>

        <a href="{{ route('petugas.saran.index') }}" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-start gap-4 group">
            <div class="p-3 bg-amber-100 text-amber-700 rounded-lg group-hover:bg-amber-600 group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-gray-800 group-hover:text-amber-600 transition">Kritik & Saran</h4>
                <p class="text-xs text-gray-500 mt-1">Laporan saran & masukan pengunjung.</p>
            </div>
        </a>

        <a href="{{ route('petugas.laporan.index') }}" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-start gap-4 group">
            <div class="p-3 bg-slate-100 text-slate-700 rounded-lg group-hover:bg-slate-800 group-hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-gray-800 group-hover:text-blue-600 transition">Laporan SKM</h4>
                <p class="text-xs text-gray-500 mt-1">Cetak rekap nilai SKM dan filter periode.</p>
            </div>
        </a>
    </div>

    <!-- 2 Tables Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 5 Responden Terbaru -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    5 Responden Terbaru
                </h3>
                <a href="{{ route('petugas.respondent.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">Lihat Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b">
                            <th class="pb-2 font-semibold">Nama</th>
                            <th class="pb-2 font-semibold">Destinasi</th>
                            <th class="pb-2 font-semibold">Tanggal</th>
                            <th class="pb-2 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentRespondents as $r)
                        <tr>
                            <td class="py-2.5 font-medium text-gray-800">{{ $r->nama ?: 'Anonim' }}</td>
                            <td class="py-2.5 text-gray-600">{{ $r->destination ? $r->destination->nama : '-' }}</td>
                            <td class="py-2.5 text-gray-400">{{ $r->created_at ? $r->created_at->format('d/m H:i') : '-' }}</td>
                            <td class="py-2.5 text-right">
                                <a href="{{ route('petugas.respondent.show', $r) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-slate-400">Belum ada data responden.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5 Kritik & Saran Terbaru -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    5 Kritik & Saran Terbaru
                </h3>
                <a href="{{ route('petugas.saran.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">Lihat Semua &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentSaran as $s)
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-100 text-xs">
                    <div class="flex items-center justify-between text-slate-400 mb-1">
                        <span class="font-semibold text-gray-700">{{ $s->nama ?: 'Anonim' }} ({{ $s->destination ? $s->destination->nama : 'Destinasi' }})</span>
                        <span>{{ $s->created_at ? $s->created_at->format('d/m/Y') : '-' }}</span>
                    </div>
                    <p class="text-gray-600 italic">"{{ Str::limit($s->saran_masukan, 90) }}"</p>
                </div>
                @empty
                <div class="py-4 text-center text-slate-400 text-xs">Belum ada kritik dan saran.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
