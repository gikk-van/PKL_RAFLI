@extends('layouts.app')

@section('title', 'Kelola Destinasi Wisata')

@section('header', 'Destinasi Wisata Jepara')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-slate-600 text-sm">Kelola daftar destinasi wisata Kabupaten Jepara yang akan dinilai oleh masyarakat.</p>
        <a href="{{ route('admin.destination.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg inline-flex items-center font-semibold shadow-sm transition text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Destinasi
        </a>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-auto">
            <table class="w-full table-auto">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr class="text-left text-slate-700 text-xs font-bold uppercase tracking-wider">
                        <th class="p-3 text-left w-24">Gambar</th>
                        <th class="p-3 text-left">Nama Destinasi</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($destinations as $d)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3">
                                @if($d->gambar)
                                    <img src="{{ asset('storage/' . $d->gambar) }}" alt="{{ $d->nama }}" class="w-16 h-16 object-cover rounded-lg border border-slate-200 shadow-sm">
                                @else
                                    <div class="w-16 h-16 bg-slate-100 border border-slate-200 rounded-lg flex items-center justify-center text-slate-400 font-semibold text-xs">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td class="p-3 font-semibold text-slate-800">{{ $d->nama }}</td>
                            <td class="p-3 text-slate-600 text-sm max-w-md truncate">{{ $d->deskripsi ?: '-' }}</td>
                            <td class="p-3 text-center">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="{{ route('admin.destination.edit', $d) }}" aria-label="Edit" data-tooltip="Edit" class="icon-btn text-blue-600 hover:text-blue-800 rounded px-2 py-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    
                                    <form method="POST" action="{{ route('admin.destination.destroy', $d) }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="openDeleteModal(this)" aria-label="Hapus" data-tooltip="Hapus" class="icon-btn text-red-600 hover:text-red-800 rounded px-2 py-1">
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
                            <td colspan="4" class="p-8 text-center text-slate-400">Belum ada destinasi wisata yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
