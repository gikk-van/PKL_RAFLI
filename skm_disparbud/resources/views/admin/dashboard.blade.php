@extends('layouts.app')

@section('title','Dashboard Admin')

@section('header','Dashboard')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="gradient-card p-4 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-sm muted-on-gradient">Total Responden</div>
            <div class="text-2xl font-bold">{{ $totalRespondents }}</div>
        </div>
        <div class="gradient-card-alt p-4 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-sm muted-on-gradient">Total Survei Masuk</div>
            <div class="text-2xl font-bold">{{ $totalSurveys }}</div>
        </div>
        <div class="gradient-card p-4 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-sm muted-on-gradient">Total Destinasi</div>
            <div class="text-2xl font-bold">{{ $totalDestinations }}</div>
        </div>
        <div class="gradient-card-alt p-4 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-sm muted-on-gradient">Nilai SKM</div>
            <div class="text-2xl font-bold">{{ $skm }} <span class="text-sm font-normal">({{ $skmKonversi }})</span></div>
        </div>
        <div class="gradient-card p-4 rounded-lg shadow hover:shadow-lg transition">
            <div class="text-sm muted-on-gradient">Kategori Mutu</div>
            <div class="text-2xl font-bold">{{ $kategori }} <span class="text-sm font-normal">({{ $kinerja }})</span></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Grafik Kepuasan per Unsur</h3>
            <canvas id="chartUnsur" height="120"></canvas>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Tren Kepuasan (6 Bulan Terakhir)</h3>
            <canvas id="chartTrend" height="120"></canvas>
            <div id="trendSummary" class="mt-4"></div>
        </div>
    </div>

    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold mb-3">Daftar Unsur & Rata-rata</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @foreach($unsurAverages as $u)
                <div class="p-3 border rounded card-subtle">
                    <div class="text-sm text-gray-700">{{ $u['kode'] }} - {{ $u['nama'] }}</div>
                    <div class="text-xl font-bold">{{ $u['avg'] }}</div>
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
            const grad = ctx.createLinearGradient(0, 0, 0, elUnsur.height);
            grad.addColorStop(0, 'rgba(124,58,237,0.95)');
            grad.addColorStop(1, 'rgba(239,68,68,0.9)');

            window._chartUnsur = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Rata-rata',
                        data: dataVals,
                        backgroundColor: grad,
                        borderRadius: 10,
                        barPercentage: 0.7,
                        categoryPercentage: 0.7,
                        maxBarThickness: 48
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(17,24,39,0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            boxPadding: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(15,23,42,0.06)' },
                            ticks: { color: '#6b7280' }
                        }
                    },
                    animation: { duration: 800, easing: 'easeOutQuart' }
                }
            });
        }

        // trend with smooth line + area gradient
        const elTrend = document.getElementById('chartTrend');
        if(elTrend){
            if(window._chartTrend) window._chartTrend.destroy();
            const ctx2 = elTrend.getContext('2d');
            const gradLine = ctx2.createLinearGradient(0, 0, 0, elTrend.height);
            gradLine.addColorStop(0, 'rgba(124,58,237,1)');
            gradLine.addColorStop(1, 'rgba(239,68,68,1)');
            const gradArea = ctx2.createLinearGradient(0, 0, 0, elTrend.height);
            gradArea.addColorStop(0, 'rgba(124,58,237,0.22)');
            gradArea.addColorStop(1, 'rgba(239,68,68,0.03)');

            // Load trend data dynamically from PHP variables
            const trendLabels = {!! json_encode($trendLabels) !!};
            const trendData = {!! json_encode($trendData) !!};

            window._chartTrend = new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [{
                        label: 'Tren Kepuasan',
                        data: trendData,
                        borderColor: gradLine,
                        backgroundColor: gradArea,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: gradLine,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(17,24,39,0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            displayColors: false
                        }
                    },
                    interaction: { mode: 'nearest', axis: 'x', intersect: false },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#6b7280' } },
                        y: { grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#6b7280' } }
                    },
                    elements: { line: { cap: 'round' }, point: { hoverBorderWidth: 2 } },
                    animation: { duration: 900, easing: 'easeOutQuart' }
                }
            });
            // render textual summary under the trend chart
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
                const arrow = up ? '▲' : (delta < 0 ? '▼' : '▮');
                const changeColor = up ? 'text-green-600' : (delta < 0 ? 'text-red-600' : 'text-gray-600');

                container.innerHTML = `
                    <div class="p-4 rounded-lg bg-gradient-to-r from-white to-white/60 border border-gray-100 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm text-gray-500">Nilai Terbaru</div>
                                <div class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                                    <span class="text-gradient">${latest}</span>
                                    <span class="text-sm ${changeColor} font-semibold">${arrow} ${Math.abs(delta).toFixed(2)} (${Math.abs(pct).toFixed(1)}%)</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">Rentang</div>
                                <div class="text-sm text-gray-700">Min ${min} · Max ${max}</div>
                                <div class="text-xs text-gray-500 mt-2">Rata-rata</div>
                                <div class="text-sm font-medium">${avg}</div>
                            </div>
                        </div>
                        <div class="mt-3 text-xs text-gray-500">Data per bulan: ${trendLabels.join(', ')}</div>
                    </div>
                `;
            })();
        }
    })();
</script>

@endsection
