<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Respondent;
use Illuminate\Http\Request;

class SaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Respondent::with('destination')
            ->where(function($q) {
                $q->whereNotNull('saran_masukan')->where('saran_masukan', '!=', '')
                  ->orWhereNotNull('saran')->where('saran', '!=', '');
            });

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('saran_masukan', 'like', '%' . $search . '%')
                  ->orWhere('saran', 'like', '%' . $search . '%')
                  ->orWhereHas('destination', function($qd) use ($search) {
                      $qd->where('nama', 'like', '%' . $search . '%');
                  });
            });
        }

        $saranList = $query->latest()->paginate(15)->withQueryString();

        return view('admin.saran.index', compact('saranList', 'search'));
    }

    public function show(Respondent $saran)
    {
        return view('admin.saran.show', compact('saran'));
    }

    public function destroy(Respondent $saran)
    {
        $saran->delete();
        return redirect()->route('admin.saran.index')->with('success', 'Data kritik & saran berhasil dihapus.');
    }

    public function exportExcel()
    {
        $saranList = Respondent::with('destination')
            ->where(function($q) {
                $q->whereNotNull('saran_masukan')->where('saran_masukan', '!=', '')
                  ->orWhereNotNull('saran')->where('saran', '!=', '');
            })
            ->latest()
            ->get();

        $filename = "saran_dan_masukan_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Nama Responden', 'Destinasi', 'Tanggal', 'Saran & Masukan'];

        $callback = function() use($saranList, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns, ';');

            foreach ($saranList as $index => $item) {
                $row['No'] = $index + 1;
                $row['Nama Responden'] = $item->nama ?: 'Anonim';
                $row['Destinasi'] = $item->destination ? $item->destination->nama : $item->jenis_layanan;
                $row['Tanggal'] = $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-';
                $row['Saran & Masukan'] = $item->saran_masukan ?: $item->saran;

                fputcsv($file, array_values($row), ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $saranList = Respondent::with('destination')
            ->where(function($q) {
                $q->whereNotNull('saran_masukan')->where('saran_masukan', '!=', '')
                  ->orWhereNotNull('saran')->where('saran', '!=', '');
            })
            ->latest()
            ->get();

        return view('admin.saran.pdf', compact('saranList'));
    }
}
