<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Respondent;
use App\Models\Unsur;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRespondents = Respondent::count();
        $totalSurveys = Answer::select('respondent_id')->distinct()->count('respondent_id');
        $totalDestinations = \App\Models\Destination::count();
        $unsurs = Unsur::where('kode', '!=', 'S5')->where('kode', '!=', 'U5')->withCount('questions')->get();

        // compute average per unsur
        $unsurAverages = Unsur::where('kode', '!=', 'S5')->where('kode', '!=', 'U5')->with(['answers'])->get()->map(function($u){
            $avg = $u->answers()->avg('value') ?: 0;
            return ['kode'=>$u->kode,'nama'=>$u->nama,'avg'=>round($avg,2)];
        });

        // overall SKM based on Permenpan-RB 14/2017: weighted average of active elements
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

        // official Kemenpan-RB category and performance mapping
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

        // build monthly trend for last 6 months dynamically
        $trendLabels = [];
        $trendData = [];
        for($i = 5; $i >= 0; $i--){
            $dt = Carbon::now()->subMonths($i)->startOfMonth();
            $start = $dt->copy()->startOfMonth();
            $end = $dt->copy()->endOfMonth();
            $label = $dt->format('M');
            
            $monthlyAverages = [];
            $activeUnsurs = Unsur::where('kode', '!=', 'S5')->where('kode', '!=', 'U5')->get();
            foreach ($activeUnsurs as $u) {
                $monthlyAverages[] = Answer::where('unsur_id', $u->id)
                    ->whereBetween('created_at', [$start->toDateTimeString(), $end->toDateTimeString()])
                    ->avg('value') ?: 0;
            }
            $numActive = count($activeUnsurs);
            $monthlySkm = 0;
            if ($numActive > 0) {
                $monthlySkm = array_sum($monthlyAverages) / $numActive;
            }
            
            $trendLabels[] = $label;
            $trendData[] = round($monthlySkm, 2);
        }

        return view('admin.dashboard', compact('totalRespondents','totalSurveys','totalDestinations','skm','skmKonversi','kategori','kinerja','unsurAverages','unsurs','trendLabels','trendData'));
    }
}
