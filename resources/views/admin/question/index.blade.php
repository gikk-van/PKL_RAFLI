@extends('layouts.app')

@section('title','Pertanyaan')

@section('header','Daftar Pertanyaan')

@section('content')
<div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
    <div class="flex justify-between items-center mb-4 bg-slate-50 border border-slate-200 p-3 rounded-lg">
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Pertanyaan Survei</h3>
            <p class="text-xs text-slate-500">Daftar butir kuesioner yang dinilai oleh pengunjung.</p>
        </div>
        <a href="{{ route('admin.question.create') }}" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg inline-flex items-center text-xs font-semibold shadow-sm transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Pertanyaan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full table-auto text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr class="text-left text-slate-700 text-xs font-bold uppercase tracking-wider">
                    <th class="p-3 w-44">Unsur Pelayanan</th>
                    <th class="p-3">Butir Pertanyaan</th>
                    <th class="p-3 text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($questions as $q)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-3">
                            <span class="inline-block px-2.5 py-0.5 rounded bg-slate-100 text-slate-800 font-semibold text-xs border border-slate-200">
                                {{ $q->unsur->kode ?? '-' }} - {{ $q->unsur->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="p-3 text-slate-800 font-medium">{{ $q->isi }}</td>
                        <td class="p-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.question.edit', $q) }}" class="icon-btn text-blue-600 hover:text-blue-800 rounded px-2 py-1" aria-label="Edit" data-tooltip="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M4 20h4.586a1 1 0 00.707-.293l10.414-10.414a1 1 0 000-1.414L16.121 4.586a1 1 0 00-1.414 0L4.879 14.414A1 1 0 004.586 15H4v.586A1 1 0 004 20z" />
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.question.destroy', $q) }}" class="inline-block delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="icon-btn text-red-600 hover:text-red-800 rounded px-2 py-1" onclick="openDeleteModal(this)" aria-label="Hapus" data-tooltip="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-8 text-center text-slate-400">Belum ada pertanyaan kuesioner.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $questions->links() }}</div>
</div>
@endsection
