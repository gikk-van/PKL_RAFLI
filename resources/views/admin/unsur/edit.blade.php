@extends('layouts.app')

@section('title', 'Edit Unsur SKM')

@section('header', 'Edit Unsur SKM')

@section('content')
<div class="max-w-lg">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200">
            <div>
                <h3 class="font-bold text-slate-800">Edit Unsur</h3>
                <span class="text-xs text-blue-700 font-semibold">{{ $unsur->kode }} — {{ $unsur->nama }}</span>
            </div>
            <a href="{{ route('admin.unsur.index') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        @if($unsur->questions()->count() > 0)
        <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-900">
            ⚠️ Unsur ini memiliki <strong>{{ $unsur->questions()->count() }} pertanyaan</strong> terkait.
            Perubahan nama/kode akan mempengaruhi tampilan kuesioner.
        </div>
        @endif

        <form method="POST" action="{{ route('admin.unsur.update', $unsur) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Unsur <span class="text-red-500">*</span></label>
                <input type="text" name="kode" value="{{ old('kode', $unsur->kode) }}" required maxlength="20"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('kode') border-red-400 @enderror"
                    placeholder="Contoh: U1, U2">
                @error('kode')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unsur <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $unsur->nama) }}" required maxlength="200"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('nama') border-red-400 @enderror"
                    placeholder="Nama lengkap unsur pelayanan">
                @error('nama')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Bobot Unsur <span class="text-red-500">*</span></label>
                <input type="number" name="bobot" value="{{ old('bobot', $unsur->bobot) }}" required min="0" step="0.01"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('bobot') border-red-400 @enderror">
                @error('bobot')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
                <textarea name="keterangan" rows="3" maxlength="500"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('keterangan') border-red-400 @enderror"
                    placeholder="Penjelasan singkat...">{{ old('keterangan', $unsur->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Perbarui Unsur
                </button>
                <a href="{{ route('admin.unsur.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
