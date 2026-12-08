@extends('layouts.app')

@section('title', 'Manajemen Unsur SKM')

@section('header', 'Manajemen Unsur SKM')

@section('content')
<div class="space-y-6">

    {{-- Header Bar --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-bold text-slate-800">Daftar Unsur Pelayanan SKM</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Unsur digunakan sebagai kategori pertanyaan pada kuesioner survei kepuasan. Total: <strong>{{ $unsurs->count() }}</strong> unsur terdaftar.
            </p>
        </div>
        <a href="{{ route('admin.unsur.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm transition text-sm whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Unsur Baru
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
        <table class="w-full table-auto text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr class="text-left text-slate-700 text-xs font-bold uppercase tracking-wider">
                    <th class="p-3 text-center w-14">No</th>
                    <th class="p-3 w-20">Kode</th>
                    <th class="p-3">Nama Unsur</th>
                    <th class="p-3 text-center w-20">Bobot</th>
                    <th class="p-3 text-center w-28">Jml Pertanyaan</th>
                    <th class="p-3">Keterangan</th>
                    <th class="p-3 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($unsurs as $i => $u)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-3 text-center text-slate-500 font-medium">{{ $i + 1 }}</td>
                    <td class="p-3">
                        <span class="inline-block px-2.5 py-0.5 rounded bg-slate-100 text-slate-800 font-bold text-xs border border-slate-200">{{ $u->kode }}</span>
                    </td>
                    <td class="p-3 font-semibold text-slate-800">{{ $u->nama }}</td>
                    <td class="p-3 text-center text-slate-700 font-medium">{{ number_format($u->bobot, 2) }}</td>
                    <td class="p-3 text-center">
                        @if($u->questions_count > 0)
                            <a href="{{ route('admin.question.index') }}" class="inline-block px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-semibold hover:bg-blue-100 transition">
                                {{ $u->questions_count }} pertanyaan
                            </a>
                        @else
                            <span class="text-slate-400 text-xs">—</span>
                        @endif
                    </td>
                    <td class="p-3 text-slate-500 text-xs max-w-xs truncate" title="{{ $u->keterangan }}">
                        {{ $u->keterangan ?: '—' }}
                    </td>
                    <td class="p-3">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Edit --}}
                            <a href="{{ route('admin.unsur.edit', $u) }}"
                               class="icon-btn text-blue-600 hover:bg-blue-50 rounded px-2 py-1"
                               title="Edit Unsur">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M4 20h4.586a1 1 0 00.707-.293l10.414-10.414a1 1 0 000-1.414L16.121 4.586a1 1 0 00-1.414 0L4.879 14.414A1 1 0 004.586 15H4v.586A1 1 0 004 20z"/>
                                </svg>
                            </a>

                            {{-- Hapus — disabled jika ada pertanyaan --}}
                            @if($u->questions_count > 0)
                                <button type="button"
                                    class="icon-btn text-slate-300 cursor-not-allowed rounded px-2 py-1"
                                    title="Tidak bisa dihapus: masih ada {{ $u->questions_count }} pertanyaan terkait"
                                    disabled>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            @else
                                <form action="{{ route('admin.unsur.destroy', $u) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="openDeleteModal(this)"
                                        class="icon-btn text-red-600 hover:bg-red-50 rounded px-2 py-1"
                                        title="Hapus Unsur">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-slate-400">
                        Belum ada unsur terdaftar.
                        <a href="{{ route('admin.unsur.create') }}" class="text-blue-600 font-semibold hover:underline ml-1">Tambah sekarang →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Info Box --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-900">
        <p class="font-semibold mb-1">ℹ️ Catatan Penggunaan Unsur:</p>
        <ul class="list-disc list-inside space-y-1 text-xs text-blue-800">
            <li>Unsur adalah kategori pertanyaan dalam kuesioner SKM, sesuai Permenpan-RB No. 14 Tahun 2017.</li>
            <li>Setiap pertanyaan harus dikaitkan ke satu unsur.</li>
            <li>Unsur yang sudah memiliki pertanyaan terkait <strong>tidak dapat dihapus</strong> — hapus pertanyaannya terlebih dahulu.</li>
            <li>Nilai <strong>Bobot</strong> digunakan dalam perhitungan SKM (standar: <code class="bg-blue-100 px-1.5 py-0.5 rounded font-mono">1/jumlah_unsur</code>).</li>
        </ul>
    </div>
</div>
@endsection
