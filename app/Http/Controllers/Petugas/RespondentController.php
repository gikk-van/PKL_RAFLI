<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Option;
use App\Models\Respondent;
use Illuminate\Http\Request;

class RespondentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Respondent::with('destination');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhereHas('destination', function($qd) use ($search) {
                      $qd->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        $respondents = $query->latest()->paginate(20)->withQueryString();

        return view('petugas.respondent.index', compact('respondents', 'search'));
    }

    public function show(Respondent $respondent)
    {
        $respondent->load(['destination', 'answers.question.unsur']);
        $options = Option::orderBy('value')->get()->keyBy('value');
        return view('petugas.respondent.show', compact('respondent', 'options'));
    }
}
