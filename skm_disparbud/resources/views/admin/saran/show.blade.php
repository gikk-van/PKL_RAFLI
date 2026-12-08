@extends('layouts.app')

@section('title', 'Detail Kritik & Saran')

@section('header', 'Detail Kritik & Saran')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="bg-white p-6 rounded shadow">
        <div class="flex items-center justify-between mb-4 pb-4 border-b">
            <h3 class="text-lg font-bold text-gray-800">Profil Responden</h3>
            <a href="{{ route('admin.saran.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded font-semibold hover:bg-gray-300 transition text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Responden</span>
                <span class="text-base font-semibold text-gray-800">{{ $saran->nama ?: 'Anonim' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Destinasi</span>
                <span class="text-base font-semibold text-gray-800">{{ $saran->destination ? $saran->destination->nama : $saran->jenis_layanan }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</span>
                <span class="text-base font-medium text-gray-800">{{ $saran->email ?: 'Tidak Diisi' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">No HP / WhatsApp</span>
                <span class="text-base font-medium text-gray-800">{{ $saran->no_hp ?: 'Tidak Diisi' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Umur</span>
                <span class="text-base font-medium text-gray-800">{{ $saran->umur ? $saran->umur . ' Tahun' : '-' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Kelamin</span>
                <span class="text-base font-medium text-gray-800">{{ $saran->jenis_kelamin == 'L' ? 'Laki-laki' : ($saran->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendidikan</span>
                <span class="text-base font-medium text-gray-800">{{ $saran->pendidikan ?: '-' }}</span>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal Mengisi</span>
                <span class="text-base font-medium text-gray-800">{{ $saran->created_at ? $saran->created_at->format('d/m/Y H:i:s') : '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Saran Content Card -->
    <div class="bg-white p-6 rounded shadow border-l-4 border-purple-600">
        <h3 class="text-sm font-bold text-purple-700 uppercase tracking-wider mb-3">Saran & Masukan</h3>
        <div class="text-gray-800 text-lg leading-relaxed whitespace-pre-line bg-gray-50 p-4 rounded border">
            {{ $saran->saran_masukan ?: $saran->saran }}
        </div>
    </div>
</div>
@endsection
