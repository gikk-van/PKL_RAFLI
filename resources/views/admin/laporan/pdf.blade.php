<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil SKM - Destinasi Wisata Jepara</title>
    <style>
        @page {
            size: A4;
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #111;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat Resmi */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .kop-instansi {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }
        .kop-dinas {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 2px 0;
        }
        .kop-alamat {
            font-size: 9pt;
            font-style: italic;
            margin: 2px 0 0 0;
            color: #333;
        }

        /* Judul Dokumen */
        .judul-dokumen {
            text-align: center;
            margin-bottom: 16px;
        }
        .judul-dokumen h2 {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            text-decoration: underline;
        }
        .judul-dokumen p {
            font-size: 10pt;
            margin: 3px 0 0 0;
        }

        /* Metadata Filter */
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 10.5pt;
        }
        .meta-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }
        .meta-table td.label {
            width: 22%;
            font-weight: bold;
        }
        .meta-table td.separator {
            width: 2%;
        }

        /* Tabel Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10pt;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #333;
            padding: 6px 8px;
        }
        table.data-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 9.5pt;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }

        /* Hasil Akhir Box */
        .hasil-box {
            border: 1.5px solid #222;
            padding: 10px 14px;
            margin-bottom: 16px;
            background-color: #fafafa;
        }
        .hasil-box table {
            width: 100%;
            font-size: 11pt;
        }
        .hasil-box td {
            padding: 3px 0;
        }
        .mutu-badge {
            display: inline-block;
            font-weight: bold;
            padding: 2px 8px;
            border: 1px solid #000;
        }

        /* Lembar Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 25px;
        }
        .ttd-box {
            float: right;
            width: 240px;
            text-align: center;
            font-size: 10.5pt;
        }
        .ttd-space {
            height: 65px;
        }
        .clear { clear: both; }

        /* Tombol Cetak Browser */
        .no-print {
            background-color: #f3f4f6;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: right;
            border: 1px solid #e5e7eb;
            font-family: Arial, sans-serif;
        }
        .btn-print {
            padding: 7px 15px;
            background-color: #7c3aed;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
        }
        .btn-back {
            padding: 7px 15px;
            background-color: #6b7280;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12px;
            text-decoration: none;
            margin-left: 8px;
        }

        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <!-- Tombol cetak saat dibuka di browser -->
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Dokumen / Simpan PDF</button>
        <a href="{{ route('admin.laporan.index', request()->query()) }}" class="btn-back">← Kembali ke Sistem</a>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat">
        <div class="kop-instansi">Pemerintah Kabupaten Jepara</div>
        <div class="kop-dinas">Dinas Pariwisata dan Kebudayaan</div>
        <div class="kop-alamat">
            Jl. Alun-alun No. 1 Jepara, Jawa Tengah 59411 &bull; Telp: (0291) 591234 &bull; Email: disparbud@jeparakab.go.id
        </div>
    </div>

    <!-- Judul Dokumen -->
    <div class="judul-dokumen">
        <h2>Laporan Hasil Pengukuran Indeks Kepuasan Masyarakat (IKM)</h2>
        <p>Berdasarkan Peraturan Menteri Pendayagunaan Aparatur Negara dan Reformasi Birokrasi RI No. 14 Tahun 2017</p>
    </div>

    <!-- Metadata Laporan -->
    <table class="meta-table">
        <tr>
            <td class="label">Unit Pelayanan / Destinasi</td>
            <td class="separator">:</td>
            <td class="font-bold">{{ $selectedDestination ? $selectedDestination->nama : 'Semua Destinasi Wisata Kabupaten Jepara' }}</td>
        </tr>
        <tr>
            <td class="label">Periode Survei</td>
            <td class="separator">:</td>
            <td>
                @if($startDate && $endDate)
                    {{ date('d/m/Y', strtotime($startDate)) }} s/d {{ date('d/m/Y', strtotime($endDate)) }}
                @elseif($startDate)
                    Mulai {{ date('d/m/Y', strtotime($startDate)) }} s/d Sekarang
                @elseif($endDate)
                    Sampai dengan {{ date('d/m/Y', strtotime($endDate)) }}
                @else
                    Seluruh Periode Terdata
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Jumlah Responden</td>
            <td class="separator">:</td>
            <td>{{ number_format($totalRespondents) }} Orang Responden</td>
        </tr>
        <tr>
            <td class="label">Tanggal Cetak</td>
            <td class="separator">:</td>
            <td>{{ date('d F Y, H:i') }} WIB</td>
        </tr>
    </table>

    <!-- Tabel Rekapitulasi Unsur Pelayanan -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Kode</th>
                <th>Unsur Pelayanan</th>
                <th style="width: 18%;">Rata-rata (Skala 4)</th>
                <th style="width: 20%;">Nilai Konversi (100)</th>
                <th style="width: 18%;">Mutu Pelayanan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($unsurAverages as $idx => $u)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center font-bold">{{ $u['kode'] }}</td>
                    <td>{{ $u['nama'] }}</td>
                    <td class="text-center">{{ number_format($u['avg'], 2) }}</td>
                    <td class="text-center font-bold">{{ number_format($u['konversi'], 2) }}</td>
                    <td class="text-center">{{ $u['mutu'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data unsur yang terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Kotak Hasil Akhir SKM -->
    <div class="hasil-box">
        <table>
            <tr>
                <td style="width: 40%; font-weight: bold;">Nilai Indeks SKM (Skala 1 - 4)</td>
                <td style="width: 5%;">:</td>
                <td style="font-weight: bold; font-size: 13pt;">{{ number_format($skm, 2) }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Nilai Konversi IKM (Skala 25 - 100)</td>
                <td>:</td>
                <td style="font-weight: bold; font-size: 13pt;">{{ number_format($skmKonversi, 2) }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Mutu Pelayanan</td>
                <td>:</td>
                <td>
                    <span class="mutu-badge">{{ $kategori }}</span> 
                    <strong>({{ $kinerja }})</strong>
                </td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Demografi Responden -->
    <div style="margin-bottom: 16px;">
        <div style="font-weight: bold; font-size: 10.5pt; margin-bottom: 4px;">Rekapitulasi Responden:</div>
        <table class="data-table" style="font-size: 9.5pt;">
            <tr>
                <td style="width: 20%; background-color: #f7f7f7;"><strong>Jenis Kelamin</strong></td>
                <td>Laki-laki: <strong>{{ $genderL }}</strong> orang &bull; Perempuan: <strong>{{ $genderP }}</strong> orang</td>
            </tr>
            <tr>
                <td style="background-color: #f7f7f7;"><strong>Pendidikan</strong></td>
                <td>
                    @foreach($pendidikanStats as $p => $c)
                        {{ $p ?: 'Lainnya' }}: <strong>{{ $c }}</strong>{{ !$loop->last ? ' &bull; ' : '' }}
                    @endforeach
                </td>
            </tr>
        </table>
    </div>

    <!-- Tanda Tangan -->
    <div class="ttd-container">
        <div class="ttd-box">
            <div>Jepara, {{ date('d F Y') }}</div>
            <div>Mengetahui,</div>
            <div style="font-weight: bold;">Kepala Dinas Pariwisata &amp; Kebudayaan<br>Kabupaten Jepara</div>
            <div class="ttd-space"></div>
            <div style="font-weight: bold; text-decoration: underline;">( ...................................................... )</div>
            <div>NIP. ....................................................</div>
        </div>
        <div class="clear"></div>
    </div>

    <script>
        // Auto print trigger bila dibuka langsung
        window.addEventListener('DOMContentLoaded', () => {
            // setTimeout(() => window.print(), 600);
        });
    </script>
</body>
</html>
