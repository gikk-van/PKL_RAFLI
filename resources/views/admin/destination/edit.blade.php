@extends('layouts.app')

@section('title', 'Edit Destinasi Wisata')

@section('header', 'Edit Destinasi')

@section('content')
<div class="space-y-6 max-w-2xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.destination.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition inline-flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <form method="POST" action="{{ route('admin.destination.update', $destination) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-semibold text-slate-700 mb-1">Nama Destinasi Wisata <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $destination->nama) }}" required class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 transition @error('nama') border-red-500 @enderror" placeholder="Masukkan nama destinasi wisata">
                @error('nama')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 transition @error('deskripsi') border-red-500 @enderror" placeholder="Masukkan deskripsi destinasi wisata">{{ old('deskripsi', $destination->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Foto / Gambar Destinasi Saat Ini</label>
                @if($destination->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $destination->gambar) }}" alt="{{ $destination->nama }}" class="w-32 h-32 object-cover rounded-lg shadow-sm border border-slate-200">
                    </div>
                @else
                    <p class="text-slate-500 text-xs italic mb-2">Belum ada foto yang diupload.</p>
                @endif
                
                <label for="gambar" class="block text-sm font-semibold text-slate-700 mb-1">Ganti Foto / Gambar</label>
                <input type="file" name="gambar" id="gambar" accept="image/*" class="w-full border border-slate-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 transition text-slate-600 @error('gambar') border-red-500 @enderror">
                <p class="text-slate-400 text-xs mt-1">Biarkan kosong jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG (Maks. 2MB)</p>
                @error('gambar')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-2">
                <a href="{{ route('admin.destination.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg inline-flex items-center text-sm font-semibold shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
