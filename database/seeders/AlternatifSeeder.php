<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AlternatifSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Alternatif::truncate();

        $data = [
            [
                'kode'  => 'A1',
                'nama'  => 'Ardinata Kos 1B Banyuning',
                'foto'  => 'https://sgp1.digitaloceanspaces.com/www.sewakost.com-69925f5b4547e/listings/09-2025/ad194068/ardinata-kos-1b-platinum-612409276_large.jpg',
                'alamat'=> 'Jl. Pulau Komodo, Gang Jeruk'
            ],
            [
                'kode'  => 'A2',
                'nama'  => 'Kos Putri Singaraja Br. Tegal',
                'foto'  => 'https://sgp1.digitaloceanspaces.com/www.sewakost.com-69925f5b4547e/listings/05-2023/ad124650/kos-putri-singaraja-br-tegal-450214002_large.jpg',
                'alamat'=> 'Jl. Pahlawan GG. XI'
            ],
            [
                'kode'  => 'A3',
                'nama'  => 'Kos Bakti Seraga',
                'foto'  => 'https://sgp1.digitaloceanspaces.com/www.sewakost.com-69925f5b4547e/listings/11-2022/ad103259/kos-bakti-seraga-471888187_large.jpg',
                'alamat'=> 'Bakti Seraga sebelah pencucian mobil Auto Murti'
            ],
            [
                'kode'  => 'A4',
                'nama'  => 'Kos dekat Kampus Undiksha',
                'foto'  => 'https://sgp1.digitaloceanspaces.com/www.sewakost.com-69925f5b4547e/listings/07-2022/ad86666/kamar-kos-dekat-kampus-undiksha-universitas-pe-358762943_large.jpg',
                'alamat'=> 'Jalan Gunung Rinjani, Blok D Nomor 1, Singaraja, Buleleng, Balia'
            ],
            [
                'kode'  => 'A5',
                'nama'  => 'Kost Bali Kharisma',
                'foto'  => 'https://sgp1.digitaloceanspaces.com/www.sewakost.com-69925f5b4547e/listings/09-2020/ad42392/kost-bali-843601317_large.jpg',
                'alamat'=> 'JJln. Toya Anakan V.A, LC 8 Singaraja Bali'
            ],
        ];

        foreach ($data as $d) \App\Models\Alternatif::create($d);
    }
}