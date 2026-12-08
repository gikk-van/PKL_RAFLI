@extends('layouts.petugas')

@section('title', 'Data Responden - Portal Petugas')

@section('header', 'Data Responden Survei')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <!-- Search -->
        <form method="GET" action="{{ route('petugas.respondent.index') }}" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, hp..." class="border p-2 rounded-lg w-72 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('petugas.respondent.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition text-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('survey.form') }}" target="_blank" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition text-sm flex items-center gap-2 self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Input Responden Baru
        </a>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full table-auto text-sm">
                <thead>
                    <tr class="border-b text-left text-slate-500 bg-slate-50">
                        <th class="p-3">Nama Responden</th>
                        <th class="p-3 text-center">Umur</th>
                        <th class="p-3 text-center">Jenis Kelamin</th>
                        <th class="p-3">Destinasi Wisata</th>
                        <th class="p-3 text-center">Tanggal</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($respondents as $r)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 font-semibold text-gray-800">{{ $r->nama ?: 'Anonim' }}</td>
                            <td class="p-3 text-center text-slate-600">{{ $r->umur ? $r->umur . ' th' : '-' }}</td>
                            <td class="p-3 text-center text-slate-600">{{ $r->jenis_kelamin == 'L' ? 'Laki-laki' : ($r->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                    {{ $r->destination ? $r->destination->nama : $r->jenis_layanan }}
                                </span>
                            </td>
                            <td class="p-3 text-center text-slate-500 text-xs">{{ $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('petugas.respondent.show', $r) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white rounded-lg text-xs font-semibold transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-400">Tidak ada data responden ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $respondents->links() }}
        </div>
    </div>
</div>
@endsection
