@extends('layouts.petugas')

@section('title', 'Detail Kritik & Saran - Portal Petugas')

@section('header', 'Detail Kritik & Saran Pengunjung')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-gray-800">Profil Responden</h3>
            <a href="{{ route('petugas.saran.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-semibold hover:bg-slate-200 transition text-xs flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Nama</span>
                <span class="font-bold text-gray-800">{{ $saran->nama ?: 'Anonim' }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Destinasi</span>
                <span class="font-bold text-blue-700">{{ $saran->destination ? $saran->destination->nama : $saran->jenis_layanan }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Email</span>
                <span class="text-gray-800">{{ $saran->email ?: 'Tidak Diisi' }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">No HP / WA</span>
                <span class="text-gray-800">{{ $saran->no_hp ?: 'Tidak Diisi' }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Umur / Kelamin</span>
                <span class="text-gray-800">{{ $saran->umur ? $saran->umur . ' Tahun' : '-' }} ({{ $saran->jenis_kelamin == 'L' ? 'Laki-laki' : ($saran->jenis_kelamin == 'P' ? 'Perempuan' : '-') }})</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Tanggal Mengisi</span>
                <span class="text-gray-800">{{ $saran->created_at ? $saran->created_at->format('d/m/Y H:i:s') : '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Saran Content Card -->
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-600 border border-slate-200">
        <h3 class="text-xs font-bold text-blue-700 uppercase tracking-wider mb-2">Isi Kritik & Saran Masukan</h3>
        <div class="text-gray-800 text-base leading-relaxed whitespace-pre-line bg-blue-50/50 p-4 rounded-lg border border-blue-100">
            {{ $saran->saran_masukan }}
        </div>
    </div>
</div>
@endsection
