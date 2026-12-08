@extends('layouts.petugas')

@section('title', 'Detail Responden - Portal Petugas')

@section('header', 'Detail Responden Survei')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-gray-800">Biodata Pengunjung</h3>
            <a href="{{ route('petugas.respondent.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-semibold hover:bg-slate-200 transition text-xs flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Nama</span>
                <span class="font-bold text-gray-800">{{ $respondent->nama ?: 'Anonim' }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Destinasi Wisata</span>
                <span class="font-bold text-blue-700">{{ $respondent->destination ? $respondent->destination->nama : $respondent->jenis_layanan }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Email</span>
                <span class="text-gray-800">{{ $respondent->email ?: 'Tidak Diisi' }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">No HP / WA</span>
                <span class="text-gray-800">{{ $respondent->no_hp ?: 'Tidak Diisi' }}</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Umur / Kelamin</span>
                <span class="text-gray-800">{{ $respondent->umur ? $respondent->umur . ' Tahun' : '-' }} ({{ $respondent->jenis_kelamin == 'L' ? 'Laki-laki' : ($respondent->jenis_kelamin == 'P' ? 'Perempuan' : '-') }})</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-lg">
                <span class="block text-xs font-semibold text-slate-400 uppercase">Tanggal Isi</span>
                <span class="text-gray-800">{{ $respondent->created_at ? $respondent->created_at->format('d/m/Y H:i') : '-' }}</span>
            </div>
        </div>

        @if($respondent->saran_masukan)
        <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg">
            <span class="block text-xs font-bold text-amber-800 uppercase mb-1">Kritik & Saran Pengunjung:</span>
            <p class="text-sm text-amber-900 leading-relaxed italic">"{{ $respondent->saran_masukan }}"</p>
        </div>
        @endif
    </div>

    <!-- Answers table -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base font-bold text-gray-800 mb-4">Jawaban Kuesioner SKM</h3>
        <div class="overflow-x-auto">
            <table class="w-full table-auto text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b text-slate-500 text-left">
                        <th class="p-3">Unsur Pelayanan</th>
                        <th class="p-3">Pertanyaan</th>
                        <th class="p-3 text-center">Jawaban Responden</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($respondent->answers as $a)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 font-semibold text-slate-700 text-xs">{{ $a->unsur->kode ?? '' }} - {{ $a->unsur->nama ?? '' }}</td>
                            <td class="p-3 text-slate-800">{{ $a->question->isi ?? '' }}</td>
                            <td class="p-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $options[$a->value]->label ?? $a->value }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
