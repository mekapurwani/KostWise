<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['kode'=>'C1','nama'=>'Harga',      'tipe'=>'cost',    'bobot'=>3],
            ['kode'=>'C2','nama'=>'Jarak',       'tipe'=>'cost',    'bobot'=>4],
            ['kode'=>'C3','nama'=>'Fasilitas',   'tipe'=>'benefit', 'bobot'=>4],
            ['kode'=>'C4','nama'=>'Keamanan',    'tipe'=>'benefit', 'bobot'=>5],
            ['kode'=>'C5','nama'=>'Kebersihan',  'tipe'=>'benefit', 'bobot'=>4],
        ];
        foreach ($data as $d) \App\Models\Kriteria::create($d);
    }
}
