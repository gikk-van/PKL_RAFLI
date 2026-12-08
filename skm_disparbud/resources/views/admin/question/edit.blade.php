@extends('layouts.app')

@section('title','Edit Pertanyaan')

@section('header','Edit Pertanyaan')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-lg">
    <form method="POST" action="{{ route('admin.question.update', $question) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="unsur_id" class="block text-sm font-semibold text-gray-700 mb-1">Unsur</label>
            <div class="flex gap-2">
                <select name="unsur_id" id="unsur_id" class="flex-1 border p-2 rounded focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition">
                    <option value="">Pilih unsur</option>
                    @foreach($unsurs as $u)
                        <option value="{{ $u->id }}" {{ old('unsur_id', $question->unsur_id) == $u->id ? 'selected' : '' }} data-kode="{{ $u->kode }}" data-nama="{{ $u->nama }}" data-bobot="{{ $u->bobot }}" data-keterangan="{{ $u->keterangan }}">{{ $u->kode }} - {{ $u->nama }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="openUnsurModal('create')" class="px-3 py-2 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded border border-purple-200 inline-flex items-center justify-center font-semibold transition" title="Tambah Unsur Baru">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </button>
                <button type="button" id="btnEditUnsur" onclick="openUnsurModal('edit')" class="px-3 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded border border-blue-200 inline-flex items-center justify-center font-semibold transition hidden" title="Edit Unsur Terpilih">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M4 20h4.586a1 1 0 00.707-.293l10.414-10.414a1 1 0 000-1.414L16.121 4.586a1 1 0 00-1.414 0L4.879 14.414A1 1 0 004.586 15H4v.586A1 1 0 004 20z" />
                    </svg>
                </button>
            </div>
            @error('unsur_id')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="block text-sm">Isi Pertanyaan</label>
            <textarea name="isi" class="w-full border p-2 rounded">{{ old('isi', $question->isi) }}</textarea>
            @error('isi')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="flex gap-2 card-subtle p-3 rounded">
            <button class="px-4 py-2 btn-gradient rounded inline-flex items-center font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Perbarui
            </button>
            <a href="{{ route('admin.question.index') }}" class="px-4 py-2 btn-outline rounded icon-btn inline-flex items-center font-semibold">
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

@include('admin.question.unsur_modal')

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectUnsur = document.getElementById('unsur_id');
    const btnEditUnsur = document.getElementById('btnEditUnsur');

    window.handleUnsurSelectChange = function() {
        if (selectUnsur && selectUnsur.value) {
            btnEditUnsur.classList.remove('hidden');
        } else if (btnEditUnsur) {
            btnEditUnsur.classList.add('hidden');
        }
    }

    if (selectUnsur) {
        selectUnsur.addEventListener('change', window.handleUnsurSelectChange);
        window.handleUnsurSelectChange(); // initial check
    }
});
</script>
@endsection
