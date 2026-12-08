<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Option;
use App\Models\Question;
use App\Models\Respondent;
use App\Models\Unsur;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function form()
    {
        $unsurs = Unsur::with('questions')->get();
        $options = Option::orderBy('value')->get();
        $destinations = \App\Models\Destination::orderBy('nama')->get();
        return view('survey.form', compact('unsurs','options','destinations'));
    }

    public function submit(Request $request)
    {
        $rules = [
            'nama' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|regex:/^[0-9+\-\s\(\)]+$/|max:25',
            'umur' => 'required|integer|min:1|max:120',
            'jenis_kelamin' => 'required|in:L,P',
            'pendidikan' => 'required|string',
            'pendidikan_lainnya' => 'required_if:pendidikan,Lainnya|nullable|string|max:255',
            'pekerjaan' => 'nullable|string',
            'destination_id' => 'required|exists:destinations,id',
            'saran_masukan' => 'nullable|string',
        ];

        $questions = Question::whereHas('unsur', function($q) {
            $q->where('kode', '!=', 'S5');
        })->pluck('id')->toArray();

        foreach($questions as $qid){
            $rules['answer.'.$qid] = 'required|integer|min:1|max:4';
        }

        $data = $request->validate($rules);

        $dest = \App\Models\Destination::find($request->input('destination_id'));
        $jenisLayanan = $dest ? $dest->nama : 'Lainnya';

        $pendidikan = $request->input('pendidikan');
        if ($pendidikan === 'Lainnya') {
            $pendidikan = $request->input('pendidikan_lainnya');
        }

        $respondent = Respondent::create([
            'nama' => $request->input('nama'),
            'email' => $request->input('email'),
            'no_hp' => $request->input('no_hp'),
            'umur' => $request->input('umur'),
            'jenis_kelamin' => $request->input('jenis_kelamin'),
            'pendidikan' => $pendidikan,
            'pekerjaan' => $request->input('pekerjaan'),
            'jenis_layanan' => $jenisLayanan,
            'destination_id' => $request->input('destination_id'),
            'saran_masukan' => $request->input('saran_masukan'),
        ]);

        if ($request->has('answer')) {
            foreach($request->input('answer') as $qid => $val){
                $q = Question::find($qid);
                if(!$q) continue;
                // Exclude S5 rating if submitted
                if($q->unsur && $q->unsur->kode === 'S5') continue;
                Answer::create([
                    'respondent_id' => $respondent->id,
                    'question_id' => $q->id,
                    'unsur_id' => $q->unsur_id,
                    'value' => (int)$val,
                ]);
            }
        }

        return redirect()->route('survey.thanks');
    }

    public function thanks()
    {
        return view('survey.thanks');
    }
}
