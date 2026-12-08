@extends('layouts.app')

@section('title','Edit Pertanyaan')

@section('header','Edit Pertanyaan')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 max-w-lg">
    <form method="POST" action="{{ route('admin.question.update', $question) }}">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1 text-slate-700">Unsur Pelayanan</label>
            <div class="flex gap-2">
                <select name="unsur_id" id="unsurSelect" class="flex-1 border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 text-sm">
                    <option value="">Pilih unsur pelayanan</option>
                    @foreach($unsurs as $u)
                        <option value="{{ $u->id }}" {{ old('unsur_id', $question->unsur_id) == $u->id ? 'selected' : '' }}>{{ $u->kode }} - {{ $u->nama }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="openAddUnsurModal()" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold shadow-sm transition flex items-center justify-center text-lg" title="Tambah Unsur Baru">+</button>
                <button type="button" onclick="openEditUnsurModal()" id="editUnsurBtn" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold shadow-sm transition flex items-center justify-center opacity-50 cursor-not-allowed" disabled title="Edit Unsur Terpilih">✏️</button>
            </div>
            @error('unsur_id')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-1 text-slate-700">Isi Pertanyaan</label>
            <textarea name="isi" class="w-full border border-slate-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-slate-900 text-sm" rows="3">{{ old('isi', $question->isi) }}</textarea>
            @error('isi')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="flex gap-2 pt-2 border-t border-slate-100">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg inline-flex items-center text-sm font-semibold shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Perbarui
            </button>
            <a href="{{ route('admin.question.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg inline-flex items-center text-sm font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Batal
            </a>
        </div>
    </form>
</div>

@include('admin.question._unsur_modals')
@endsection
