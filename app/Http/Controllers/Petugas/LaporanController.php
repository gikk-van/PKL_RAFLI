<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use Illuminate\Http\Request;

class LaporanController extends AdminLaporanController
{
    /**
     * Tampilkan halaman utama Laporan SKM di Portal Petugas
     */
    public function index(Request $request)
    {
        $data = $this->getLaporanData($request);
        return view('petugas.laporan.index', $data);
    }

    /**
     * Cetak PDF resmi Laporan SKM dari Portal Petugas
     */
    public function exportPdf(Request $request)
    {
        $data = $this->getLaporanData($request, false);
        return view('petugas.laporan.pdf', $data);
    }
}
