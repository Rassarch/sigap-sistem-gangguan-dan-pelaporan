<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class TechnicianSeeder extends Seeder
{
    public function run(): void
    {
        $technicians = [
            [
                'name' => 'Rendy Wibowo',
                'email' => 'rendy@famika.id',
                'password' => Hash::make('rendt123'),
                'plat_nomor' => 'BE 4455 AB',
                'wilayah' => 'Metro',
                'mitra' => 'Famika',
                'spesialisasi' => 'Gangguan',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@telkom.co.id',
                'password' => Hash::make('budi123'),
                'plat_nomor' => 'BE 7788 CD',
                'wilayah' => 'Metro',
                'mitra' => 'Telkom',
                'spesialisasi' => 'Instalasi',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],

            // Tambahan 5 teknisi Metro
            [
                'name' => 'Faiz Ramadhan',
                'email' => 'faiz@famika.id',
                'password' => Hash::make('faiz123'),
                'plat_nomor' => 'BE 1122 EF',
                'wilayah' => 'Metro',
                'mitra' => 'Famika',
                'spesialisasi' => 'PSB',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@telkom.co.id',
                'password' => Hash::make('andi123'),
                'plat_nomor' => 'BE 3344 GH',
                'wilayah' => 'Metro',
                'mitra' => 'Telkom',
                'spesialisasi' => 'Gangguan',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],
            [
                'name' => 'Rama Romansyah',
                'email' => 'rama@famika.id',
                'password' => Hash::make('rama123'),
                'plat_nomor' => 'BE 5566 IJ',
                'wilayah' => 'Metro',
                'mitra' => 'Famika',
                'spesialisasi' => 'Instalasi',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],
            [
                'name' => 'Eko Prasetyo',
                'email' => 'eko@telkom.co.id',
                'password' => Hash::make('eko123'),
                'plat_nomor' => 'BE 7788 KL',
                'wilayah' => 'Metro',
                'mitra' => 'Telkom',
                'spesialisasi' => 'PSB',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],
            [
                'name' => 'Yoga Pratama',
                'email' => 'yoga@famika.id',
                'password' => Hash::make('yoga123'),
                'plat_nomor' => 'BE 9900 MN',
                'wilayah' => 'Metro',
                'mitra' => 'Famika',
                'spesialisasi' => 'Gangguan',
                'status_ketersediaan' => 'available',
                'role' => 'technician',
            ],
        ];

        foreach ($technicians as $tech) {
            User::create($tech);
        }
    }
}