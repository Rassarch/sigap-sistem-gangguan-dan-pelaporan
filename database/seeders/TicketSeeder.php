<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil teknisi untuk assignment
        $teknisi = User::where('role', 'technician')->get();

        // Data dummy dengan berbagai status dan jenis gangguan
        $tickets = [
            // OPEN TICKETS (Belum ditangani)
            [
                'id_pelanggan'   => 'PLG-1001',
                'nama_pelanggan' => 'Budi Santoso',
                'id_odp'         => 'ODP-JKT-001',
                'jenis_gangguan' => 'Loss (Merah)',
                'status'         => 'open',
                'is_massal'      => false,
                'teknisi_id'     => null,
                'lat_odp'        => -6.2088,
                'lng_odp'        => 106.8456,
            ],
            [
                'id_pelanggan'   => 'PLG-1002',
                'nama_pelanggan' => 'Siti Nurhaliza',
                'id_odp'         => 'ODP-JKT-002',
                'jenis_gangguan' => 'Modem Rusak',
                'status'         => 'open',
                'is_massal'      => false,
                'teknisi_id'     => null,
                'lat_odp'        => -6.2115,
                'lng_odp'        => 106.8490,
            ],
            [
                'id_pelanggan'   => 'PLG-1003',
                'nama_pelanggan' => 'Ahmad Wijaya',
                'id_odp'         => 'ODP-JKT-003',
                'jenis_gangguan' => 'Intermittent',
                'status'         => 'open',
                'is_massal'      => false,
                'teknisi_id'     => null,
                'lat_odp'        => -6.2145,
                'lng_odp'        => 106.8523,
            ],
            [
                'id_pelanggan'   => 'PLG-1004',
                'nama_pelanggan' => 'Rina Kusuma',
                'id_odp'         => 'ODP-JKT-004',
                'jenis_gangguan' => 'Upgrade ONT',
                'status'         => 'open',
                'is_massal'      => false,
                'teknisi_id'     => null,
                'lat_odp'        => -6.2178,
                'lng_odp'        => 106.8556,
            ],

            // IN PROGRESS TICKETS (Sedang ditangani)
            [
                'id_pelanggan'   => 'PLG-2001',
                'nama_pelanggan' => 'Dedi Firmansyah',
                'id_odp'         => 'ODP-JKT-101',
                'jenis_gangguan' => 'Loss (Merah)',
                'status'         => 'in_progress',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->addMinutes(30),
                'lat_odp'        => -6.2210,
                'lng_odp'        => 106.8589,
            ],
            [
                'id_pelanggan'   => 'PLG-2002',
                'nama_pelanggan' => 'Lina Marlina',
                'id_odp'         => 'ODP-JKT-102',
                'jenis_gangguan' => 'Kabel Putus (Pusat)',
                'status'         => 'in_progress',
                'is_massal'      => true,
                'teknisi_id'     => $teknisi->count() > 1 ? $teknisi->get(1)->id : $teknisi->first()->id,
                'estimated_arrival' => now()->addHour(),
                'lat_odp'        => -6.2243,
                'lng_odp'        => 106.8622,
            ],
            [
                'id_pelanggan'   => 'PLG-2003',
                'nama_pelanggan' => 'Hendra Gunawan',
                'id_odp'         => 'ODP-JKT-103',
                'jenis_gangguan' => 'Modem Rusak',
                'status'         => 'in_progress',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->addMinutes(45),
                'lat_odp'        => -6.2276,
                'lng_odp'        => 106.8655,
            ],
            [
                'id_pelanggan'   => 'PLG-2004',
                'nama_pelanggan' => 'Maya Sari',
                'id_odp'         => 'ODP-JKT-104',
                'jenis_gangguan' => 'Intermittent',
                'status'         => 'in_progress',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->count() > 1 ? $teknisi->get(1)->id : $teknisi->first()->id,
                'estimated_arrival' => now()->addMinutes(20),
                'lat_odp'        => -6.2309,
                'lng_odp'        => 106.8688,
            ],
            [
                'id_pelanggan'   => 'PLG-2005',
                'nama_pelanggan' => 'Rudi Hermawan',
                'id_odp'         => 'ODP-JKT-105',
                'jenis_gangguan' => 'Massive Outage',
                'status'         => 'in_progress',
                'is_massal'      => true,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->addHours(2),
                'lat_odp'        => -6.2342,
                'lng_odp'        => 106.8721,
            ],

            // CLOSED TICKETS (Sudah selesai)
            [
                'id_pelanggan'   => 'PLG-3001',
                'nama_pelanggan' => 'Agus Salim',
                'id_odp'         => 'ODP-JKT-201',
                'jenis_gangguan' => 'Loss (Merah)',
                'status'         => 'closed',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->subHours(2),
                'lat_odp'        => -6.2375,
                'lng_odp'        => 106.8754,
            ],
            [
                'id_pelanggan'   => 'PLG-3002',
                'nama_pelanggan' => 'Tuti Rahayu',
                'id_odp'         => 'ODP-JKT-202',
                'jenis_gangguan' => 'Modem Rusak',
                'status'         => 'closed',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->count() > 1 ? $teknisi->get(1)->id : $teknisi->first()->id,
                'estimated_arrival' => now()->subHours(3),
                'lat_odp'        => -6.2408,
                'lng_odp'        => 106.8787,
            ],
            [
                'id_pelanggan'   => 'PLG-3003',
                'nama_pelanggan' => 'Bambang Pamungkas',
                'id_odp'         => 'ODP-JKT-203',
                'jenis_gangguan' => 'Upgrade ONT',
                'status'         => 'closed',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->subDay(),
                'lat_odp'        => -6.2441,
                'lng_odp'        => 106.8820,
            ],
            [
                'id_pelanggan'   => 'PLG-3004',
                'nama_pelanggan' => 'Dewi Lestari',
                'id_odp'         => 'ODP-JKT-204',
                'jenis_gangguan' => 'Intermittent',
                'status'         => 'closed',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->count() > 1 ? $teknisi->get(1)->id : $teknisi->first()->id,
                'estimated_arrival' => now()->subHours(5),
                'lat_odp'        => -6.2474,
                'lng_odp'        => 106.8853,
            ],
            [
                'id_pelanggan'   => 'PLG-3005',
                'nama_pelanggan' => 'Eko Prasetyo',
                'id_odp'         => 'ODP-JKT-205',
                'jenis_gangguan' => 'Kabel Putus (Pusat)',
                'status'         => 'closed',
                'is_massal'      => true,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->subDays(2),
                'lat_odp'        => -6.2507,
                'lng_odp'        => 106.8886,
            ],
            [
                'id_pelanggan'   => 'PLG-3006',
                'nama_pelanggan' => 'Fitri Handayani',
                'id_odp'         => 'ODP-JKT-206',
                'jenis_gangguan' => 'Loss (Merah)',
                'status'         => 'closed',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->count() > 1 ? $teknisi->get(1)->id : $teknisi->first()->id,
                'estimated_arrival' => now()->subHours(8),
                'lat_odp'        => -6.2540,
                'lng_odp'        => 106.8919,
            ],
            [
                'id_pelanggan'   => 'PLG-3007',
                'nama_pelanggan' => 'Guntur Wibowo',
                'id_odp'         => 'ODP-JKT-207',
                'jenis_gangguan' => 'Massive Outage',
                'status'         => 'closed',
                'is_massal'      => true,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->subDays(3),
                'lat_odp'        => -6.2573,
                'lng_odp'        => 106.8952,
            ],

            // MIXED - More variety
            [
                'id_pelanggan'   => 'PLG-4001',
                'nama_pelanggan' => 'Indra Kusuma',
                'id_odp'         => 'ODP-JKT-301',
                'jenis_gangguan' => 'Loss (Merah)',
                'status'         => 'open',
                'is_massal'      => false,
                'teknisi_id'     => null,
                'lat_odp'        => -6.2606,
                'lng_odp'        => 106.8985,
            ],
            [
                'id_pelanggan'   => 'PLG-4002',
                'nama_pelanggan' => 'Joko Widodo',
                'id_odp'         => 'ODP-JKT-302',
                'jenis_gangguan' => 'Intermittent',
                'status'         => 'in_progress',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->count() > 1 ? $teknisi->get(1)->id : $teknisi->first()->id,
                'estimated_arrival' => now()->addMinutes(15),
                'lat_odp'        => -6.2639,
                'lng_odp'        => 106.9018,
            ],
            [
                'id_pelanggan'   => 'PLG-4003',
                'nama_pelanggan' => 'Kartika Sari',
                'id_odp'         => 'ODP-JKT-303',
                'jenis_gangguan' => 'Modem Rusak',
                'status'         => 'closed',
                'is_massal'      => false,
                'teknisi_id'     => $teknisi->first()->id ?? null,
                'estimated_arrival' => now()->subHours(4),
                'lat_odp'        => -6.2672,
                'lng_odp'        => 106.9051,
            ],
        ];

        // Insert semua tickets
        foreach ($tickets as $ticket) {
            Ticket::create($ticket);
        }

        $this->command->info('✅ Created ' . count($tickets) . ' tickets successfully!');
        $this->command->info('📊 Open: 5 | In Progress: 5 | Closed: 10');
    }
}