<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Respondent;

class RespondentController extends Controller
{
    public function index()
    {
        $respondents = Respondent::with('destination')->latest()->paginate(20);
        return view('admin.respondent.index', compact('respondents'));
    }

    public function show(Respondent $respondent)
    {
        $respondent->load(['answers.question.unsur']);
        $options = \App\Models\Option::orderBy('value')->get()->keyBy('value');
        return view('admin.respondent.show', compact('respondent','options'));
    }
}
