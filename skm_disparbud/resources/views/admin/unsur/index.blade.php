@extends('layouts.app')

@section('title','Unsur SKM')

@section('header','Unsur SKM')

@section('content')
<div class="bg-white p-4 rounded shadow">
        <div class="flex justify-between items-center mb-4 card-subtle p-3 rounded">
            <h3 class="font-semibold">Daftar Unsur</h3>
            <a href="{{ route('admin.unsur.create') }}" class="px-3 py-1 btn-gradient rounded icon-btn inline-flex items-center font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </a>
        </div>
    <table class="w-full table-auto">
        <thead class="card-subtle">
            <tr>
                <th class="p-2 text-center">Kode</th>
                <th class="p-2 text-left">Nama Unsur</th>
                <th class="p-2 text-center">Bobot</th>
                <th class="p-2 text-left">Keterangan</th>
                <th class="p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($unsurs as $u)
                <tr class="border-t">
                    <td class="p-2 text-center">{{ $u->kode }}</td>
                    <td class="p-2 text-left">{{ $u->nama }}</td>
                    <td class="p-2 text-center">{{ $u->bobot }}</td>
                    <td class="p-2 text-left">{{ $u->keterangan }}</td>
                    <td class="p-2 text-center">
                        <a href="{{ route('admin.unsur.edit', $u) }}" class="p-1 text-blue-600 hover:bg-blue-50 rounded mr-3 icon-btn" aria-label="Edit" data-tooltip="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M4 20h4.586a1 1 0 00.707-.293l10.414-10.414a1 1 0 000-1.414L16.121 4.586a1 1 0 00-1.414 0L4.879 14.414A1 1 0 004.586 15H4v.586A1 1 0 004 20z" />
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.unsur.destroy', $u) }}" class="inline-block delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="p-1 text-red-600 hover:bg-red-50 rounded icon-btn" onclick="openDeleteModal(this)" aria-label="Hapus" data-tooltip="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $unsurs->links() }}</div>
</div>
<!-- modal moved to layout -->
@endsection
