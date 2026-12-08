<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $destinations = [
            [
                'nama' => 'Pantai Kartini',
                'deskripsi' => 'Pantai indah dengan wahana Kura-Kura Raksasa (Ocean Park) serta dermaga penyeberangan menuju Pulau Panjang dan Karimunjawa.',
                'gambar' => null,
            ],
            [
                'nama' => 'Museum Kartini',
                'deskripsi' => 'Museum sejarah yang menyimpan benda-benda peninggalan pahlawan emansipasi wanita nasional, R.A. Kartini.',
                'gambar' => null,
            ],
            [
                'nama' => 'Pulau Panjang',
                'deskripsi' => 'Pulau eksotis berpasir putih dengan hutan tropis alami, dikelilingi perairan dangkal yang jernih, cocok untuk snorkeling.',
                'gambar' => null,
            ],
            [
                'nama' => 'Benteng Portugis',
                'deskripsi' => 'Situs cagar budaya bersejarah peninggalan kolonial yang bertengger di atas bukit batu pinggir laut, menyajikan panorama indah.',
                'gambar' => null,
            ],
            [
                'nama' => 'Taman Nasional Karimunjawa',
                'deskripsi' => 'Kepulauan eksotis dengan terumbu karang menawan, pantai pasir putih, dan habitat penyu, menjadikannya surga wisata bahari.',
                'gambar' => null,
            ],
        ];

        foreach ($destinations as $d) {
            Destination::updateOrCreate(
                ['nama' => $d['nama']],
                ['deskripsi' => $d['deskripsi'], 'gambar' => $d['gambar']]
            );
        }
    }
}
