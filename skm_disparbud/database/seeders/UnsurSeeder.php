<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unsur;

class UnsurSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode'=>'S1','nama'=>'Kebersihan Lokasi Wisata','bobot'=>1,'keterangan'=>'Kebersihan lokasi wisata'],
            ['kode'=>'S2','nama'=>'Ketersediaan Fasilitas','bobot'=>1,'keterangan'=>'Ketersediaan fasilitas'],
            ['kode'=>'S3','nama'=>'Pelayanan Petugas','bobot'=>1,'keterangan'=>'Pelayanan petugas'],
            ['kode'=>'S4','nama'=>'Akses Menuju Lokasi','bobot'=>1,'keterangan'=>'Akses menuju lokasi'],
            ['kode'=>'S5','nama'=>'Saran & Masukan','bobot'=>1,'keterangan'=>'Saran & Masukan'],
        ];
        foreach($data as $d) {
            Unsur::updateOrCreate([
                'kode' => $d['kode']
            ], $d);
        }
    }
}
