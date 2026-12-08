@extends('layouts.app')

@section('title', 'Kritik & Saran')

@section('header', 'Kelola Kritik & Saran')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-4 rounded shadow">
        <!-- Search bar -->
        <form method="GET" action="{{ route('admin.saran.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, destinasi, atau saran..." class="border p-2 rounded w-72 focus:ring-2 focus:ring-purple-500 focus:outline-none text-sm">
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded font-semibold hover:bg-purple-700 transition text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.saran.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded font-semibold hover:bg-gray-300 transition text-sm">Reset</a>
            @endif
        </form>

        <!-- Export buttons -->
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.saran.export.excel', ['search' => $search]) }}" class="px-4 py-2 bg-green-600 text-white rounded font-semibold hover:bg-green-700 transition text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Excel
            </a>
            <a href="{{ route('admin.saran.export.pdf', ['search' => $search]) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded font-semibold hover:bg-red-700 transition text-sm flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak PDF
            </a>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white p-4 rounded shadow">
        <div class="overflow-auto">
            <table class="w-full table-auto border-collapse">
                <thead class="card-subtle">
                    <tr class="border-b text-left text-gray-700">
                        <th class="p-3 text-center w-16">No</th>
                        <th class="p-3">Nama Responden</th>
                        <th class="p-3">Destinasi</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Saran & Masukan</th>
                        <th class="p-3 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($saranList as $index => $item)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="p-3 text-center text-gray-500 font-medium">
                                {{ $saranList->firstItem() + $index }}
                            </td>
                            <td class="p-3 font-semibold text-gray-800">
                                {{ $item->nama ?: 'Anonim' }}
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-55 text-purple-700">
                                    {{ $item->destination ? $item->destination->nama : $item->jenis_layanan }}
                                </span>
                            </td>
                            <td class="p-3 text-sm text-gray-500">
                                {{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="p-3 text-gray-700 max-w-xs truncate" title="{{ $item->saran_masukan ?: $item->saran }}">
                                {{ $item->saran_masukan ?: $item->saran }}
                            </td>
                            <td class="p-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Detail -->
                                    <a href="{{ route('admin.saran.show', $item) }}" class="icon-btn text-blue-600 hover:text-blue-800 rounded px-2 py-1" title="Lihat Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.saran.destroy', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="openDeleteModal(this)" class="icon-btn text-red-600 hover:text-red-800 rounded px-2 py-1" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500 font-medium">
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
