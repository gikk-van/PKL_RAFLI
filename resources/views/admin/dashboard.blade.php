@extends('layouts.app')

@section('title','Dashboard Admin')

@section('header','Dashboard Administrator')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Minimalist -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Responden</div>
            <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($totalRespondents) }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Pengunjung terdata</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Kuesioner</div>
            <div class="text-3xl font-extrabold text-blue-700 mt-1">{{ number_format($totalSurveys) }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Survei berhasil masuk</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Destinasi Wisata</div>
            <div class="text-3xl font-extrabold text-slate-800 mt-1">{{ number_format($totalDestinations) }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Titik lokasi wisata</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nilai Indeks SKM</div>
            <div class="text-3xl font-extrabold text-blue-600 mt-1">
                {{ number_format($skm, 2) }}
            </div>
            <div class="text-[11px] text-slate-500 mt-1">Konversi: <strong class="text-blue-700">{{ number_format($skmKonversi, 2) }}</strong> (100)</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori Mutu</div>
            <div class="flex items-center gap-2 mt-1">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg font-black text-lg text-white {{ $kategori == 'A' ? 'bg-emerald-600' : ($kategori == 'B' ? 'bg-blue-600' : ($kategori == 'C' ? 'bg-amber-500' : 'bg-red-600')) }}">
                    {{ $kategori }}
                </span>
                <span class="text-base font-bold text-slate-900">{{ $kinerja }}</span>
            </div>
            <div class="text-[11px] text-slate-500 mt-1">Permenpan-RB 14/2017</div>
        </div>
    </div>

    <!-- Quick Laporan Banner Minimalist -->
    <div class="bg-slate-900 rounded-xl p-5 text-white shadow-sm border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h4 class="font-bold text-base text-white">Laporan Rekapitulasi Hasil SKM</h4>
            <p class="text-xs text-slate-300 mt-0.5">Filter data berdasarkan destinasi wisata & rentang tanggal, cetak format dinas resmi atau unduh Excel.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.laporan.index') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs rounded-lg transition shadow-sm whitespace-nowrap">
                Lihat Laporan Lengkap
            </a>
            <a href="{{ route('admin.laporan.export.pdf') }}" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white font-semibold text-xs rounded-lg transition whitespace-nowrap">
                Cetak PDF Resmi
            </a>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Grafik Kepuasan per Unsur Pelayanan</h3>
                <span class="text-xs text-slate-400">Skala 1.00 - 4.00</span>
            </div>
            <canvas id="chartUnsur" height="120"></canvas>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Tren Kepuasan (6 Bulan)</h3>
                <span class="text-xs text-slate-400">Nilai SKM</span>
            </div>
            <canvas id="chartTrend" height="120"></canvas>
            <div id="trendSummary" class="mt-4"></div>
        </div>
    </div>

    <!-- Daftar Unsur & Nilai -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-900 text-sm">Rincian Nilai per Unsur Pelayanan</h3>
            <a href="{{ route('admin.unsur.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">Kelola Unsur &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($unsurAverages as $u)
                <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-bold">{{ $u['kode'] }}</span>
                        <span class="text-lg font-extrabold text-blue-700">{{ number_format($u['avg'], 2) }}</span>
                    </div>
                    <div class="text-xs text-slate-700 font-medium mt-2 leading-tight">{{ $u['nama'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    (function(){
        const unsurData = {!! json_encode($unsurAverages) !!};
        const labels = unsurData.map(u => u.kode);
        const dataVals = unsurData.map(u => u.avg);

        const elUnsur = document.getElementById('chartUnsur');
        if(elUnsur){
            if(window._chartUnsur) window._chartUnsur.destroy();
            const ctx = elUnsur.getContext('2d');

            window._chartUnsur = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Nilai Rata-rata',
                        data: dataVals,
                        backgroundColor: '#2563eb', // Minimalist solid blue
                        hoverBackgroundColor: '#1d4ed8',
                        borderRadius: 6,
                        barPercentage: 0.65,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 6,
                            callbacks: {
                                label: function(context) {
                                    return ' Nilai: ' + Number(context.raw).toFixed(2);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { weight: '600' }, color: '#64748b' }
                        },
                        y: {
                            min: 0,
                            max: 4,
                            grid: { color: '#f1f5f9' },
                            ticks: { stepSize: 1, color: '#64748b' }
                        }
                    }
                }
            });
        }

        const trendLabels = {!! json_encode($trendLabels) !!};
        const trendData = {!! json_encode($trendData) !!};

        const elTrend = document.getElementById('chartTrend');
        if(elTrend){
            if(window._chartTrend) window._chartTrend.destroy();
            const ctx2 = elTrend.getContext('2d');

            window._chartTrend = new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [{
                        label: 'Indeks SKM',
                        data: trendData,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.08)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 6,
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b' } },
                        y: { min: 0, max: 4, grid: { color: '#f1f5f9' }, ticks: { color: '#64748b' } }
                    }
                }
            });

            // render textual summary
            (function renderTrendSummary(){
                const container = document.getElementById('trendSummary');
                if(!container) return;
                const latest = trendData[trendData.length-1];
                const prev = trendData.length > 1 ? trendData[trendData.length-2] : null;
                const delta = prev !== null ? (latest - prev) : 0;
                const pct = prev ? (delta / prev * 100) : 0;
                const min = Math.min(...trendData);
                const max = Math.max(...trendData);
                const avg = (trendData.reduce((a,b)=>a+b,0)/trendData.length).toFixed(2);

                const up = delta > 0;
                const arrow = up ? '▲' : (delta < 0 ? '▼' : '▬');
                const changeColor = up ? 'text-emerald-600' : (delta < 0 ? 'text-red-600' : 'text-slate-600');

                container.innerHTML = `
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-xs text-slate-500 font-semibold uppercase">Bulan Terakhir</div>
                                <div class="text-2xl font-extrabold text-slate-900 flex items-center gap-2 mt-0.5">
                                    <span>${latest}</span>
                                    <span class="text-xs ${changeColor} font-bold">${arrow} ${Math.abs(delta).toFixed(2)} (${Math.abs(pct).toFixed(1)}%)</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-slate-400">Rata-rata 6 bln</div>
                                <div class="text-sm font-bold text-slate-700">${avg}</div>
                            </div>
                        </div>
                    </div>
                `;
            })();
        }
    })();
</script>
@endsection
