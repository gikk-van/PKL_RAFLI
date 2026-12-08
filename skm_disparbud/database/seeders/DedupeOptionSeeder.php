<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Option;
use Illuminate\Support\Facades\DB;

class DedupeOptionSeeder extends Seeder
{
    /**
     * Remove duplicate options (same label + value), keep the earliest id.
     */
    public function run(): void
    {
        $keeps = DB::table('options')
            ->select('label','value', DB::raw('MIN(id) as keep_id'))
            ->groupBy('label','value')
            ->pluck('keep_id');

        $allIds = Option::pluck('id')->toArray();
        $keepIds = $keeps->toArray();
        $removeIds = array_diff($allIds, $keepIds);

        if(!empty($removeIds)){
            Option::whereIn('id', $removeIds)->delete();
            $this->command->info('DedupeOptionSeeder: removed '.count($removeIds).' duplicate option(s).');
        } else {
            $this->command->info('DedupeOptionSeeder: no duplicates found.');
        }
    }
}
