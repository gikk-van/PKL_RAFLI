<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Unsur;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $unsurs = Unsur::all();
        foreach($unsurs as $u){
            $isi = "Bagaimana penilaian Anda terhadap {$u->nama}?";
            Question::firstOrCreate([
                'unsur_id' => $u->id,
                'isi' => $isi,
            ], [
                'unsur_id' => $u->id,
                'isi' => $isi,
            ]);
        }
    }
}
