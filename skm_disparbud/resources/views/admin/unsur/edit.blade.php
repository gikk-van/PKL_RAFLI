@extends('layouts.app')

@section('title','Edit Unsur')

@section('header','Edit Unsur SKM')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-lg">
    <form method="POST" action="{{ route('admin.unsur.update', $unsur) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="block text-sm">Kode Unsur</label>
            <input name="kode" value="{{ old('kode', $unsur->kode) }}" class="w-full border p-2 rounded">
            @error('kode')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="block text-sm">Nama Unsur</label>
            <input name="nama" value="{{ old('nama', $unsur->nama) }}" class="w-full border p-2 rounded">
            @error('nama')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="block text-sm">Bobot</label>
            <input name="bobot" type="number" step="0.01" value="{{ old('bobot', $unsur->bobot) }}" class="w-full border p-2 rounded">
            @error('bobot')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="block text-sm">Keterangan</label>
            <textarea name="keterangan" class="w-full border p-2 rounded">{{ old('keterangan', $unsur->keterangan) }}</textarea>
        </div>
        <div class="flex gap-2 card-subtle p-3 rounded">
            <button class="px-4 py-2 btn-gradient rounded inline-flex items-center font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Perbarui
            </button>
                <a href="{{ route('admin.unsur.index') }}" class="px-4 py-2 btn-outline rounded icon-btn inline-flex items-center font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                    <defs>
                        <linearGradient id="grad-batal" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#7c3aed" />
                            <stop offset="100%" stop-color="#ef4444" />
                        </linearGradient>
                    </defs>
                    <path stroke="url(#grad-batal)" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
