@extends('layouts.app')

@section('title', 'Tambah Unsur SKM')

@section('header', 'Tambah Unsur SKM')

@section('content')
<div class="max-w-lg">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-200">
            <h3 class="font-bold text-slate-800">Form Tambah Unsur Baru</h3>
            <a href="{{ route('admin.unsur.index') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('admin.unsur.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Unsur <span class="text-red-500">*</span></label>
                <input type="text" name="kode" value="{{ old('kode') }}" required maxlength="20"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('kode') border-red-400 @enderror"
                    placeholder="Contoh: U1, U2, SKM-1">
                @error('kode')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
                <p class="text-xs text-slate-400 mt-1">Kode unik singkatan unsur, contoh: U1 s/d U9</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unsur <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="200"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('nama') border-red-400 @enderror"
                    placeholder="Nama lengkap unsur pelayanan">
                @error('nama')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Bobot Unsur <span class="text-red-500">*</span></label>
                <input type="number" name="bobot" value="{{ old('bobot', '1.00') }}" required min="0" step="0.01"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('bobot') border-red-400 @enderror">
                @error('bobot')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
                <p class="text-xs text-slate-400 mt-1">Standar Permenpan-RB: bobot = 1 / jumlah unsur aktif</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
                <textarea name="keterangan" rows="3" maxlength="500"
                    class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 @error('keterangan') border-red-400 @enderror"
                    placeholder="Penjelasan singkat tentang unsur ini...">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Unsur
                </button>
                <a href="{{ route('admin.unsur.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
