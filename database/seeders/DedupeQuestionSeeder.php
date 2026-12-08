<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class DedupeQuestionSeeder extends Seeder
{
    /**
     * Remove duplicate questions (same unsur_id + isi), keep the earliest id.
     */
    public function run(): void
    {
        $duplicates = DB::table('questions')
            ->select('unsur_id','isi', DB::raw('MIN(id) as keep_id'))
            ->groupBy('unsur_id','isi')
            ->pluck('keep_id');

        $allIds = Question::pluck('id')->toArray();
        $keepIds = $duplicates->toArray();
        $removeIds = array_diff($allIds, $keepIds);

        if(!empty($removeIds)){
            Question::whereIn('id', $removeIds)->delete();
            $this->command->info('DedupeQuestionSeeder: removed '.count($removeIds).' duplicate question(s).');
        } else {
            $this->command->info('DedupeQuestionSeeder: no duplicates found.');
        }
    }
}
