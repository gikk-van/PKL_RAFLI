@extends('layouts.app')

@section('title','Responden')

@section('header','Data Responden')

@section('content')
<div class="bg-white p-4 rounded shadow">
    <div class="overflow-auto">
    <table class="w-full table-auto">
        <thead class="card-subtle">
            <tr>
                <th class="p-2 text-left">Nama</th>
                <th class="p-2 text-left">Email</th>
                <th class="p-2 text-left">No. HP</th>
                <th class="p-2 text-center">Umur</th>
                <th class="p-2 text-center">Tanggal</th>
                <th class="p-2 text-center">Jenis Kelamin</th>
                <th class="p-2 text-left">Destinasi Wisata</th>
                <th class="p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($respondents as $r)
                <tr class="border-t">
                    <td class="p-2">{{ $r->nama ?? '-' }}</td>
                    <td class="p-2">{{ $r->email ?? '-' }}</td>
                    <td class="p-2">{{ $r->no_hp ?? '-' }}</td>
                    <td class="p-2 text-center">{{ $r->umur ?? '-' }}</td>
                    <td class="p-2 text-center">{{ $r->created_at ? $r->created_at->format('d/m/Y') : '-' }}</td>
                    <td class="p-2 text-center">{{ $r->jenis_kelamin == 'L' ? 'Laki-laki' : ($r->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                    <td class="p-2 font-medium text-gray-800">{{ $r->destination ? $r->destination->nama : $r->jenis_layanan }}</td>
                    <td class="p-2 text-center">
                        <a href="{{ route('admin.respondent.show', $r) }}" aria-label="Detail" data-tooltip="Detail" class="icon-btn text-gray-600 hover:text-gray-800 rounded px-2 py-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <div class="mt-4">{{ $respondents->links() }}</div>
</div>
@endsection
