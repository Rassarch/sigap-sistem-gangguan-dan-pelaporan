<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Admin Metro',
            'email' => 'admin@telkom.co.id',
            'password' => bcrypt('admin123'),
            'role' => 'Admin',
        ]);

        // 2. Create Technicians (Tim Metro & Tim Gaya Baru)
        $metroTechs = [
            ['name' => 'Tim 1 Metro (Andi & Budi)', 'wilayah' => 'Metro'],
            ['name' => 'Tim 2 Metro (Candra & Dani)', 'wilayah' => 'Metro'],
        ];

        $gayaBaruTechs = [
            ['name' => 'Tim 1 Gaya Baru (Eko & Fajar)', 'wilayah' => 'Gaya Baru'],
            ['name' => 'Tim 2 Gaya Baru (Gani & Hari)', 'wilayah' => 'Gaya Baru'],
        ];

        $this->call(TechnicianSeeder::class);

        $allTechs = array_merge($metroTechs, $gayaBaruTechs);

        $createdTechs = [];
        foreach ($allTechs as $tech) {
            $createdTechs[] = User::create([
                'name' => $tech['name'],
                'email' => strtolower(str_replace(' ', '', $tech['name'])) . '@telkom.com',
                'password' => bcrypt('password'),
                'role' => 'technician',
                'wilayah' => $tech['wilayah'],
                'status_ketersediaan' => 'available', // Default standby
                'plat_nomor' => 'BE ' . rand(1000, 9999) . ' XX',
            ]);
        }

        // Ambil salah satu teknisi untuk demo tiket
        $demoTech = $createdTechs[0];

        // 3. SCENARIO 1 — MASSIVE OUTAGE (6 Tiket di ODP yang sama)
        for ($i = 1; $i <= 6; $i++) {
            Ticket::create([
                'no_tiket' => 'INC-MTR-00' . $i,
                'id_pelanggan' => '12245678900' . $i,
                'nama_pelanggan' => 'User Metro ' . $i,
                'jenis_gangguan' => 'Massive Outage',
                'id_odp' => 'ODP-METRO-01',
                'status' => 'open',
                'is_massal' => true,
                'tracking_code' => Str::random(10),
                'created_at' => now()->subMinutes(15),
            ]);
        }

        // 4. SCENARIO 2 — HOME VISIT (Gojek-Style UI)
        Ticket::create([
            'no_tiket' => 'INC-MTR-999',
            'id_pelanggan' => '122456789999',
            'nama_pelanggan' => 'Budi Santoso',
            'layanan' => 'IndiHome',
            'jenis_gangguan' => 'Loss (Merah)', // Trigger UI Gojek
            'id_odp' => 'ODP-METRO-02',
            'status' => 'on_progress',
            'is_massal' => false,
            'teknisi_id' => $demoTech->id,
            'tracking_code' => 'DEMO123',
            'estimated_arrival' => Carbon::now()->addMinutes(30),
        ]);
        
        User::create([
            'name' => 'Royan Saputra',
            'email' => strtolower(str_replace(' ', '', $tech['name'])) . '@telkom.com',
            'password' => bcrypt(Str::random(10)),
            'role' => 'technician',
            'wilayah' => 'Metro',
            'spesialisasi' => 'Assurance', // Khusus Gangguan
            'status_ketersediaan' => 'available',
        ]);

        User::create([
            'name' => 'Rendy Pratama',
            'email' => strtolower(str_replace(' ', '', $tech['name'])) . '@telkom.com',
            'password' => bcrypt(Str::random(10)),
            'role' => 'technician',
            'wilayah' => 'Metro',
            'spesialisasi' => 'PSB', // Khusus Pasang Baru
            'status_ketersediaan' => 'available',
        ]);
    }
}