<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Option;
use App\Models\Question;
use App\Models\Respondent;
use App\Models\Unsur;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SurveyController extends Controller
{
    public function form()
    {
        // Pastikan options selalu ada
        if (Option::count() === 0) {
            $defaultOptions = [
                ['label' => 'Sangat Tidak Puas', 'value' => 1],
                ['label' => 'Tidak Puas', 'value' => 2],
                ['label' => 'Puas', 'value' => 3],
                ['label' => 'Sangat Puas', 'value' => 4],
            ];
            foreach ($defaultOptions as $opt) {
                Option::create($opt);
            }
        }

        // Ambil unsur aktif beserta pertanyaannya
        $unsurs = Unsur::whereNotIn('kode', ['S5', 'U5'])
            ->with(['questions' => function($q) {
                $q->orderBy('id');
            }])
            ->orderBy('kode')
            ->get();

        $options = Option::orderBy('value')->get();
        $destinations = Destination::orderBy('nama')->get();

        return view('survey.form', compact('unsurs', 'options', 'destinations'));
    }

    public function submit(Request $request)
    {
        $rules = [
            'nama' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:25',
            'umur' => 'required|integer|min:1|max:120',
            'jenis_kelamin' => 'required|in:L,P',
            'pendidikan' => 'required|string',
            'pendidikan_lainnya' => 'required_if:pendidikan,Lainnya|nullable|string|max:255',
            'pekerjaan' => 'nullable|string|max:255',
            'destination_id' => 'required|exists:destinations,id',
            'saran_masukan' => 'nullable|string|max:3000',
        ];

        // Ambil hanya pertanyaan yang ditampilkan di form
        $questions = Question::whereHas('unsur', function($q) {
            $q->whereNotIn('kode', ['S5', 'U5']);
        })->get();

        $messages = [
            'umur.required' => 'Umur wajib diisi.',
            'umur.integer' => 'Umur harus berupa angka bulat.',
            'umur.min' => 'Umur minimal 1 tahun.',
            'umur.max' => 'Umur maksimal 120 tahun.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'pendidikan.required' => 'Pendidikan terakhir wajib dipilih.',
            'pendidikan_lainnya.required_if' => 'Mohon sebutkan pendidikan lainnya.',
            'destination_id.required' => 'Silakan pilih destinasi wisata yang Anda kunjungi.',
            'destination_id.exists' => 'Destinasi wisata yang dipilih tidak valid.',
        ];

        foreach ($questions as $q) {
            $rules['answer.' . $q->id] = 'required|integer|min:1|max:4';
            $messages['answer.' . $q->id . '.required'] = 'Pertanyaan "' . Str::limit($q->isi, 45) . '" wajib dijawab.';
        }

        $data = $request->validate($rules, $messages);

        $dest = Destination::find($request->input('destination_id'));
        $jenisLayanan = $dest ? $dest->nama : 'Destinasi Wisata';

        $pendidikan = $request->input('pendidikan');
        if ($pendidikan === 'Lainnya') {
            $pendidikan = $request->input('pendidikan_lainnya') ?: 'Lainnya';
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
            foreach ($request->input('answer') as $qid => $val) {
                $q = Question::find($qid);
                if (!$q) continue;
                if ($q->unsur && in_array($q->unsur->kode, ['S5', 'U5'])) continue;

                Answer::create([
                    'respondent_id' => $respondent->id,
                    'question_id' => $q->id,
                    'unsur_id' => $q->unsur_id,
                    'value' => (int)$val,
                ]);
            }
        }

        return redirect()->route('survey.thanks')->with('success', 'Survei berhasil dikirim! Terima kasih atas partisipasi Anda.');
    }

    public function thanks()
    {
        return view('survey.thanks');
    }
}
