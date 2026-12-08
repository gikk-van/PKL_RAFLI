@extends('layouts.app')

@section('title','Detail Responden')

@section('header','Detail Responden')

@section('content')
<div class="bg-white p-4 rounded shadow max-w-3xl">
    <div class="mb-4">
        <h3 class="text-lg font-semibold">Profil Responden</h3>
        <div class="grid grid-cols-2 gap-4 mt-2">
            <div><strong>Nama</strong><div>{{ $respondent->nama ?: 'Anonim' }}</div></div>
            <div><strong>Umur</strong><div>{{ $respondent->umur ? $respondent->umur . ' Tahun' : '-' }}</div></div>
            <div><strong>Email</strong><div>{{ $respondent->email ?: 'Tidak Diisi' }}</div></div>
            <div><strong>Nomor HP / WhatsApp</strong><div>{{ $respondent->no_hp ?: 'Tidak Diisi' }}</div></div>
            <div><strong>Jenis Kelamin</strong><div>{{ $respondent->jenis_kelamin == 'L' ? 'Laki-laki' : ($respondent->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</div></div>
            <div><strong>Pendidikan</strong><div>{{ $respondent->pendidikan ?: '-' }}</div></div>
            <div><strong>Destinasi Wisata</strong><div>{{ $respondent->destination ? $respondent->destination->nama : $respondent->jenis_layanan }}</div></div>
            <div><strong>Tanggal Mengisi</strong><div>{{ $respondent->created_at ? $respondent->created_at->format('d/m/Y H:i') : '-' }}</div></div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-semibold mb-2">Jawaban</h3>
        <div class="overflow-auto">
            <table class="w-full table-auto">
                <thead class="card-subtle"><tr><th class="p-2">Unsur</th><th class="p-2">Pertanyaan</th><th class="p-2">Jawaban</th></tr></thead>
                <tbody>
                    @foreach($respondent->answers as $a)
                        <tr class="border-t">
                            <td class="p-2">{{ $a->unsur->kode ?? '' }} - {{ $a->unsur->nama ?? '' }}</td>
                            <td class="p-2">{{ $a->question->isi ?? '' }}</td>
                            <td class="p-2">{{ $options[$a->value]->label ?? $a->value }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
