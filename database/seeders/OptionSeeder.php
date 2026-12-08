<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Option;

class OptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            ['label'=>'Sangat Tidak Puas','value'=>1],
            ['label'=>'Tidak Puas','value'=>2],
            ['label'=>'Puas','value'=>3],
            ['label'=>'Sangat Puas','value'=>4],
        ];
        foreach($options as $o) {
            Option::updateOrCreate([
                'label' => $o['label'],
                'value' => $o['value'],
            ], $o);
        }
    }
}
