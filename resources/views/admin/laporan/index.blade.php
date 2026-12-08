@extends('layouts.app')

@section('title', 'Laporan Hasil SKM')

@section('header', 'Laporan Hasil Survei Kepuasan Masyarakat (SKM)')

@section('content')
<div class="space-y-6">

    {{-- Filter Card --}}
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-200 pb-3">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Filter Periode & Destinasi</h3>
                    <p class="text-xs text-slate-500">Sesuaikan kriteria data survei yang ingin dihitung dan dicetak dalam laporan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.laporan.export.pdf', request()->query()) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Laporan PDF
                    </a>
                    <a href="{{ route('admin.laporan.export.excel', request()->query()) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Excel (CSV)
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Destinasi -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Destinasi Wisata</label>
                    <select name="destination_id" class="w-full border border-slate-300 p-2 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Semua Destinasi Wisata --</option>
                        @foreach($destinations as $d)
                            <option value="{{ $d->id }}" {{ $destinationId == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dari Tanggal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Mulai Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full border border-slate-300 p-2 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Sampai Tanggal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1 uppercase tracking-wider">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full border border-slate-300 p-2 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-sm transition inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Terapkan Filter
                </button>
                @if($destinationId || $startDate || $endDate)
                    <a href="{{ route('admin.laporan.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition">
                        Reset Filter
                    </a>
                @endif
                <span class="text-xs text-slate-400 ml-auto italic">
                    Status filter: <strong>{{ $selectedDestination ? $selectedDestination->nama : 'Semua Destinasi' }}</strong>
                    @if($startDate || $endDate)
                        ({{ $startDate ?: 'Awal' }} s/d {{ $endDate ?: 'Sekarang' }})
                    @endif
                </span>
            </div>
        </form>
    </div>

    {{-- Highlight Nilai SKM Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Responden</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($totalRespondents) }}</div>
            <p class="text-xs text-slate-500 mt-1">Pengunjung yang mengisi kuesioner</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nilai Rata-rata SKM</span>
            <div class="text-3xl font-extrabold text-blue-700 mt-1">{{ number_format($skm, 2) }}</div>
            <p class="text-xs text-slate-500 mt-1">Skala 1.00 s/d 4.00</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nilai Konversi (IKM)</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($skmKonversi, 2) }}</div>
            <p class="text-xs text-slate-500 mt-1">SKM &times; 25 (Skala 25 - 100)</p>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Mutu Pelayanan</span>
                <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg font-black text-xl text-white shadow-sm {{ $kategori == 'A' ? 'bg-emerald-600' : ($kategori == 'B' ? 'bg-blue-600' : ($kategori == 'C' ? 'bg-amber-500' : 'bg-red-600')) }}">
                        {{ $kategori }}
                    </span>
                    <div>
                        <div class="font-extrabold text-slate-800 text-sm leading-tight">{{ $kinerja }}</div>
                        <div class="text-[11px] text-slate-500">Permenpan-RB 14/2017</div>
                    </div>
                </div>
            </div>
            <div class="text-[11px] text-slate-400 mt-2 pt-2 border-t border-slate-100">Kategori mutu kepuasan</div>
        </div>
    </div>

    {{-- Tabel Rekapitulasi Nilai Per Unsur --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-200">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Rekapitulasi Nilai Per Unsur Pelayanan</h3>
                <p class="text-xs text-slate-500">Rincian nilai kepuasan per unsur pelayanan yang dinilai oleh pengunjung.</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded bg-slate-100 text-slate-700 font-semibold border border-slate-200">
                Total: {{ count($unsurAverages) }} Unsur Aktif
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="p-3 text-center w-12">No</th>
                        <th class="p-3 w-20">Kode</th>
                        <th class="p-3">Unsur Pelayanan</th>
                        <th class="p-3 text-center w-36">Nilai Rerata (1-4)</th>
                        <th class="p-3 text-center w-36">Nilai Konversi (100)</th>
                        <th class="p-3 text-center w-40">Kategori Mutu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($unsurAverages as $idx => $u)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 text-center font-medium text-slate-500">{{ $idx + 1 }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-bold text-xs">{{ $u['kode'] }}</span>
                            </td>
                            <td class="p-3 font-semibold text-slate-800">{{ $u['nama'] }}</td>
                            <td class="p-3 text-center font-bold text-slate-900 text-base">{{ number_format($u['avg'], 2) }}</td>
                            <td class="p-3 text-center font-extrabold text-blue-700 text-base">{{ number_format($u['konversi'], 2) }}</td>
                            <td class="p-3 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold {{ str_contains($u['mutu'], 'A') ? 'bg-emerald-100 text-emerald-800' : (str_contains($u['mutu'], 'B') ? 'bg-blue-100 text-blue-800' : (str_contains($u['mutu'], 'C') ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800')) }}">
                                    {{ $u['mutu'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">Belum ada unsur pelayanan yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-100 font-bold text-slate-900 border-t-2 border-slate-300">
                    <tr>
                        <td colspan="3" class="p-3.5 text-right uppercase tracking-wider text-xs">Nilai Akhir Indeks SKM:</td>
                        <td class="p-3.5 text-center text-slate-900 text-lg">{{ number_format($skm, 2) }}</td>
                        <td class="p-3.5 text-center text-blue-700 text-lg">{{ number_format($skmKonversi, 2) }}</td>
                        <td class="p-3.5 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-slate-800 text-white shadow-sm">
                                {{ $kategori }} - {{ $kinerja }}
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Demografi Responden --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <!-- Jenis Kelamin -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <h4 class="font-bold text-slate-800 text-sm mb-3 pb-2 border-b border-slate-200">Distribusi Jenis Kelamin Responden</h4>
            <div class="grid grid-cols-2 gap-3">
                <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 text-center">
                    <span class="text-xs font-bold text-blue-700 uppercase">Laki-laki</span>
                    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($genderL) }}</div>
                    <span class="text-[11px] text-slate-500">
                        {{ $totalRespondents > 0 ? round(($genderL / $totalRespondents) * 100, 1) : 0 }}%
                    </span>
                </div>
                <div class="p-4 bg-slate-50 rounded-lg border border-slate-200 text-center">
                    <span class="text-xs font-bold text-slate-700 uppercase">Perempuan</span>
                    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($genderP) }}</div>
                    <span class="text-[11px] text-slate-500">
                        {{ $totalRespondents > 0 ? round(($genderP / $totalRespondents) * 100, 1) : 0 }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Pendidikan -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <h4 class="font-bold text-slate-800 text-sm mb-3 pb-2 border-b border-slate-200">Tingkat Pendidikan Responden</h4>
            <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1 text-xs">
                @forelse($pendidikanStats as $p => $c)
                    <div class="flex items-center justify-between p-1.5 rounded hover:bg-slate-50">
                        <span class="font-medium text-slate-700">{{ $p ?: 'Tidak Diisi' }}</span>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ $c }} org</span>
                            <span class="text-[10px] text-slate-400">({{ $totalRespondents > 0 ? round(($c / $totalRespondents) * 100) : 0 }}%)</span>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-center py-4">Belum ada data responden.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Tabel Sampel Responden Terfilter --}}
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-200">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Daftar Responden Pendukung</h3>
                <p class="text-xs text-slate-500">Daftar responden yang termasuk ke dalam perhitungan laporan ini.</p>
            </div>
            <span class="text-xs text-slate-500">Menampilkan {{ $respondentsList->count() }} dari {{ $totalRespondents }} responden</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase border-b border-slate-200">
                    <tr>
                        <th class="p-2.5 text-center w-10">No</th>
                        <th class="p-2.5">Tanggal</th>
                        <th class="p-2.5">Nama Responden</th>
                        <th class="p-2.5 text-center">Umur</th>
                        <th class="p-2.5 text-center">L/P</th>
                        <th class="p-2.5">Pendidikan</th>
                        <th class="p-2.5">Destinasi</th>
                        <th class="p-2.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($respondentsList as $idx => $r)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-2.5 text-center text-slate-500">{{ $respondentsList->firstItem() + $idx }}</td>
                            <td class="p-2.5 text-slate-500">{{ $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td class="p-2.5 font-bold text-slate-800">{{ $r->nama ?: 'Anonim' }}</td>
                            <td class="p-2.5 text-center text-slate-600">{{ $r->umur }} th</td>
                            <td class="p-2.5 text-center font-semibold {{ $r->jenis_kelamin == 'L' ? 'text-blue-600' : 'text-slate-600' }}">{{ $r->jenis_kelamin }}</td>
                            <td class="p-2.5 text-slate-600">{{ $r->pendidikan }}</td>
                            <td class="p-2.5">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                    {{ $r->destination ? $r->destination->nama : $r->jenis_layanan }}
                                </span>
                            </td>
                            <td class="p-2.5 text-center">
                                <a href="{{ route('admin.respondent.show', $r) }}" class="text-blue-600 hover:underline font-semibold">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-slate-400">Tidak ada responden yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $respondentsList->links() }}
        </div>
    </div>

</div>
@endsection
