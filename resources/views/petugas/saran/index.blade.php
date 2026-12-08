@extends('layouts.petugas')

@section('title', 'Kritik & Saran - Portal Petugas')

@section('header', 'Kritik & Saran Pengunjung')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <!-- Search bar -->
        <form method="GET" action="{{ route('petugas.saran.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, destinasi, atau saran..." class="border p-2 rounded-lg w-72 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </button>
            @if($search)
                <a href="{{ route('petugas.saran.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition text-sm">Reset</a>
            @endif
        </form>

        <!-- Export buttons -->
        <div class="flex items-center gap-2">
            <a href="{{ route('petugas.saran.export.excel', ['search' => $search]) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-semibold hover:bg-emerald-700 transition text-sm flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Excel
            </a>
            <a href="{{ route('petugas.saran.export.pdf', ['search' => $search]) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition text-sm flex items-center gap-1.5 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak PDF
            </a>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full table-auto text-sm">
                <thead>
                    <tr class="border-b text-left text-slate-500 bg-slate-50">
                        <th class="p-3 text-center w-14">No</th>
                        <th class="p-3">Nama Responden</th>
                        <th class="p-3">Destinasi</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Saran & Masukan</th>
                        <th class="p-3 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($saranList as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 text-center text-slate-500 font-medium">
                                {{ $saranList->firstItem() + $index }}
                            </td>
                            <td class="p-3 font-semibold text-gray-800">
                                {{ $item->nama ?: 'Anonim' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                    {{ $item->destination ? $item->destination->nama : $item->jenis_layanan }}
                                </span>
                            </td>
                            <td class="p-3 text-sm text-slate-500">
                                {{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="p-3 text-slate-700 max-w-xs truncate" title="{{ $item->saran_masukan }}">
                                {{ $item->saran_masukan }}
                            </td>
                            <td class="p-3 text-center">
                                <a href="{{ route('petugas.saran.show', $item) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white rounded-lg text-xs font-semibold transition" title="Lihat Detail">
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
                            <td colspan="6" class="p-8 text-center text-slate-400">
                                Tidak ada data kritik & saran yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $saranList->links() }}
        </div>
    </div>
</div>
@endsection
