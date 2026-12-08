<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Respondent;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        $totalRespondents = Respondent::count();
        $todayRespondents = Respondent::whereDate('created_at', $today)->count();
        $monthRespondents = Respondent::where('created_at', '>=', $startOfMonth)->count();
        $totalSaran = Respondent::whereNotNull('saran_masukan')->where('saran_masukan', '!=', '')->count();
        $totalDestinations = Destination::count();

        // 5 Responden Terbaru
        $recentRespondents = Respondent::with('destination')->latest()->take(5)->get();

        // 5 Saran & Masukan Terbaru
        $recentSaran = Respondent::with('destination')
            ->whereNotNull('saran_masukan')
            ->where('saran_masukan', '!=', '')
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalRespondents',
            'todayRespondents',
            'monthRespondents',
            'totalSaran',
            'totalDestinations',
            'recentRespondents',
            'recentSaran'
        ));
    }
}
