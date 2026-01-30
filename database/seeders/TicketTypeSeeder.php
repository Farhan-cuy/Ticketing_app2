<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ticketTypes = [
            [
                'name' => 'Regular',
                'description' => 'Tiket standar dengan fasilitas umum',
            ],
            [
                'name' => 'Premium',
                'description' => 'Tiket premium dengan fasilitas eksklusif',
            ],
            [
                'name' => 'VIP',
                'description' => 'Tiket VIP dengan akses spesial dan meet & greet',
            ],
            [
                'name' => 'VVIP',
                'description' => 'Tiket VVIP dengan fasilitas terlengkap dan akses backstage',
            ],
        ];

        foreach ($ticketTypes as $type) {
            TicketType::create($type);
        }
    }
}
