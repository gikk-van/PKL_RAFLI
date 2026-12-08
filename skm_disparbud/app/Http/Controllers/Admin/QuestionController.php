<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Unsur;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('unsur')->latest()->paginate(20);
        return view('admin.question.index', compact('questions'));
    }

    public function create()
    {
        $unsurs = Unsur::orderBy('kode')->get();
        return view('admin.question.create', compact('unsurs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unsur_id' => 'required|exists:unsurs,id',
            'isi' => 'required',
        ]);
        Question::create($data);
        return redirect()->route('admin.question.index')->with('success','Pertanyaan ditambahkan');
    }

    public function edit(Question $question)
    {
        $unsurs = Unsur::orderBy('kode')->get();
        return view('admin.question.edit', compact('question','unsurs'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'unsur_id' => 'required|exists:unsurs,id',
            'isi' => 'required',
        ]);
        $question->update($data);
        return redirect()->route('admin.question.index')->with('success','Pertanyaan diperbarui');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return back()->with('success','Pertanyaan dihapus');
    }
}
