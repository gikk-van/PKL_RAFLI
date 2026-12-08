<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kritik &amp; Saran - Portal Petugas SKM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #1d4ed8;
        }
        .header .sub {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 7px 9px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #eff6ff;
            font-weight: bold;
            color: #1d4ed8;
        }
        tr:nth-child(even) { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge-petugas {
            display: inline-block;
            background: #1d4ed8;
            color: white;
            font-size: 9px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            vertical-align: middle;
            margin-left: 6px;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 15px; background: #1d4ed8; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            🖨️ Cetak Halaman Ini
        </button>
        <a href="{{ route('petugas.saran.index') }}" style="margin-left: 10px; padding: 8px 15px; background: #6b7280; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; text-decoration: none;">
            ← Kembali
        </a>
    </div>

    <div class="header">
        <h1>Laporan Kritik &amp; Saran <span class="badge-petugas">Portal Petugas</span></h1>
        <p class="sub">Survei Kepuasan Masyarakat (SKM) Destinasi Wisata Jepara</p>
        <p class="sub">Dicetak pada: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <div class="meta-row">
        <span>Total Data: <strong>{{ $saranList->count() }}</strong> entri saran &amp; masukan</span>
        <span>Dicetak oleh: <strong>Petugas - Portal Petugas Pelayanan</strong></span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 20%;">Nama Responden</th>
                <th style="width: 20%;">Destinasi</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 40%;">Kritik, Saran &amp; Masukan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($saranList as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama ?: 'Anonim' }}</td>
                    <td>{{ $item->destination ? $item->destination->nama : $item->jenis_layanan }}</td>
                    <td>{{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}</td>
                    <td style="white-space: pre-wrap;">{{ $item->saran_masukan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data kritik &amp; saran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dibuat otomatis oleh Sistem Informasi SKM Destinasi Wisata — Portal Petugas.
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => { window.print(); }, 500);
        });
    </script>
</body>
</html>
