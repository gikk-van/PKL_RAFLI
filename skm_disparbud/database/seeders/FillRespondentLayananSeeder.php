<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Respondent;

class FillRespondentLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $updated = Respondent::whereNull('jenis_layanan')
            ->orWhere('jenis_layanan', '')
            ->update(['jenis_layanan' => 'Lainnya']);

        $firstDest = \App\Models\Destination::first();
        if ($firstDest) {
            Respondent::whereNull('destination_id')->update(['destination_id' => $firstDest->id]);
        }

        $this->command->info("FillRespondentLayananSeeder: updated {$updated} respondent(s) - set jenis_layanan='Lainnya' and set destination_id if null.");
    }
}
