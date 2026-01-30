<?php

namespace Database\Seeders;

use App\Models\Tiket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = [
            [
                'event_id' => 1,
                'ticket_type_id' => 2, // Premium
                'harga' => 1500000,
                'stok' => 100,
            ],
            [
                'event_id' => 1,
                'ticket_type_id' => 1, // Regular
                'harga' => 500000,
                'stok' => 500,
            ],
            [
                'event_id' => 2,
                'ticket_type_id' => 2, // Premium
                'harga' => 200000,
                'stok' => 300,
            ],
            [
                'event_id' => 3,
                'ticket_type_id' => 2, // Premium
                'harga' => 300000,
                'stok' => 200,
            ],
        ];
        foreach ($tickets as $ticket) {
            Tiket::create($ticket);
        }
    }
}
