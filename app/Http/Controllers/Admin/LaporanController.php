<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Destination;
use App\Models\Respondent;
use App\Models\Unsur;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman utama Laporan SKM dengan form filter & ringkasan hasil
     */
    public function index(Request $request)
    {
        $data = $this->getLaporanData($request);
        return view('admin.laporan.index', $data);
    }

    /**
     * Tampilan cetak / PDF resmi Laporan SKM
     */
    public function exportPdf(Request $request)
    {
        $data = $this->getLaporanData($request, false);
        return view('admin.laporan.pdf', $data);
    }

    /**
     * Unduh Laporan Rekapitulasi dalam format Excel / CSV
     */
    public function exportExcel(Request $request)
    {
        $data = $this->getLaporanData($request, false);

        $destNama = $data['selectedDestination'] ? str_replace(' ', '_', $data['selectedDestination']->nama) : 'Semua_Destinasi';
        $filename = "Laporan_SKM_{$destNama}_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

            // Header Laporan
            fputcsv($file, ['LAPORAN HASIL PENGUKURAN SURVEI KEPUASAN MASYARAKAT (SKM)'], ';');
            fputcsv($file, ['DESTINASI WISATA KABUPATEN JEPARA'], ';');
            fputcsv($file, [''], ';');
            fputcsv($file, ['Destinasi', $data['selectedDestination'] ? $data['selectedDestination']->nama : 'Semua Destinasi Wisata'], ';');
            fputcsv($file, ['Periode', ($data['startDate'] ?: 'Awal') . ' s/d ' . ($data['endDate'] ?: 'Sekarang')], ';');
            fputcsv($file, ['Jumlah Responden', $data['totalRespondents'] . ' Orang'], ';');
            fputcsv($file, ['Nilai SKM (Skala 4)', number_format($data['skm'], 2)], ';');
            fputcsv($file, ['Nilai Konversi (Skala 100)', number_format($data['skmKonversi'], 2)], ';');
            fputcsv($file, ['Mutu Pelayanan', $data['kategori'] . ' (' . $data['kinerja'] . ')'], ';');
            fputcsv($file, ['Tanggal Unduh', date('d-m-Y H:i:s')], ';');
            fputcsv($file, [''], ';');

            // Tabel Nilai Per Unsur
            fputcsv($file, ['--- NILAI RATA-RATA PER UNSUR PELAYANAN ---'], ';');
            fputcsv($file, ['No', 'Kode', 'Nama Unsur Pelayanan', 'Nilai Rata-rata (Skala 4)', 'Nilai Konversi (Skala 100)', 'Kategori'], ';');

            foreach ($data['unsurAverages'] as $idx => $u) {
                fputcsv($file, [
                    $idx + 1,
                    $u['kode'],
                    $u['nama'],
                    number_format($u['avg'], 2),
                    number_format($u['konversi'], 2),
                    $u['mutu']
                ], ';');
            }

            fputcsv($file, [''], ';');

            // Tabel Data Responden
            fputcsv($file, ['--- DAFTAR RESPONDEN ---'], ';');
            fputcsv($file, ['No', 'Tanggal', 'Nama', 'Umur', 'L/P', 'Pendidikan', 'Pekerjaan', 'Destinasi Wisata', 'Saran / Masukan'], ';');

            foreach ($data['allRespondents'] as $idx => $r) {
                fputcsv($file, [
                    $idx + 1,
                    $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-',
                    $r->nama ?: 'Anonim',
                    $r->umur,
                    $r->jenis_kelamin,
                    $r->pendidikan,
                    $r->pekerjaan ?: '-',
                    $r->destination ? $r->destination->nama : $r->jenis_layanan,
                    $r->saran_masukan ?: '-'
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Kalkulasi data laporan berdasarkan parameter filter (Destinasi & Rentang Tanggal)
     */
    protected function getLaporanData(Request $request, $paginate = true)
    {
        $destinations = Destination::orderBy('nama')->get();
        $destinationId = $request->input('destination_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query filter responden
        $query = Respondent::query();

        if ($destinationId) {
            $query->where('destination_id', $destinationId);
        }
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $allRespondents = (clone $query)->with('destination')->latest()->get();
        $respondentIds = $allRespondents->pluck('id')->toArray();
        $totalRespondents = count($respondentIds);

        // Ambil unsur pelayanan aktif (sesuai Permenpan-RB, tanpa unsur S5/U5 yang merupakan saran teks)
        $unsurs = Unsur::whereNotIn('kode', ['S5', 'U5'])->orderBy('kode')->get();

        $unsurAverages = $unsurs->map(function($u) use ($respondentIds) {
            $avg = 0;
            $count = 0;
            if (!empty($respondentIds)) {
                $avg = Answer::where('unsur_id', $u->id)
                    ->whereIn('respondent_id', $respondentIds)
                    ->avg('value') ?: 0;
                $count = Answer::where('unsur_id', $u->id)
                    ->whereIn('respondent_id', $respondentIds)
                    ->count();
            }

            $konversi = round($avg * 25, 2);

            $mutu = 'D (Tidak Baik)';
            if ($konversi >= 88.31) {
                $mutu = 'A (Sangat Baik)';
            } elseif ($konversi >= 76.61) {
                $mutu = 'B (Baik)';
            } elseif ($konversi >= 65.00) {
                $mutu = 'C (Kurang Baik)';
            }

            return [
                'id'       => $u->id,
                'kode'     => $u->kode,
                'nama'     => $u->nama,
                'bobot'    => $u->bobot,
                'total'    => $count,
                'avg'      => round($avg, 2),
                'konversi' => $konversi,
                'mutu'     => $mutu,
            ];
        });

        // Hitung Nilai Rata-rata Tertimbang SKM (Permenpan-RB 14/2017)
        $n = count($unsurAverages);
        $skm = 0;
        if ($n > 0) {
            $bobot = 1 / $n;
            foreach ($unsurAverages as $u) {
                $skm += $u['avg'] * $bobot;
            }
        }
        $skm = round($skm, 2);
        $skmKonversi = round($skm * 25, 2);

        // Mutu Pelayanan Keseluruhan
        $kategori = 'D';
        $kinerja = 'Tidak Baik';
        if ($skmKonversi >= 88.31) {
            $kategori = 'A';
            $kinerja = 'Sangat Baik';
        } elseif ($skmKonversi >= 76.61) {
            $kategori = 'B';
            $kinerja = 'Baik';
        } elseif ($skmKonversi >= 65.00) {
            $kategori = 'C';
            $kinerja = 'Kurang Baik';
        }

        // Demografi Responden
        $genderL = $allRespondents->where('jenis_kelamin', 'L')->count();
        $genderP = $allRespondents->where('jenis_kelamin', 'P')->count();

        $pendidikanStats = $allRespondents->groupBy('pendidikan')->map->count();

        $selectedDestination = $destinationId ? Destination::find($destinationId) : null;

        $respondentsList = $paginate 
            ? (clone $query)->with('destination')->latest()->paginate(15)->withQueryString()
            : $allRespondents;

        return [
            'destinations'        => $destinations,
            'destinationId'       => $destinationId,
            'startDate'           => $startDate,
            'endDate'             => $endDate,
            'totalRespondents'    => $totalRespondents,
            'unsurAverages'       => $unsurAverages,
            'skm'                 => $skm,
            'skmKonversi'         => $skmKonversi,
            'kategori'            => $kategori,
            'kinerja'             => $kinerja,
            'genderL'             => $genderL,
            'genderP'             => $genderP,
            'pendidikanStats'     => $pendidikanStats,
            'selectedDestination' => $selectedDestination,
            'respondentsList'     => $respondentsList,
            'allRespondents'      => $allRespondents,
        ];
    }
}
