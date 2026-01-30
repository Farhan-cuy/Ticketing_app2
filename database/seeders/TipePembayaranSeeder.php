<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipePembayaran;

class TipePembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipePembayaran = [
            [
                'nama' => 'BNI',
                'deskripsi' => 'Transfer Bank BNI - Pembayaran melalui transfer ke rekening BNI.',
            ],
            [
                'nama' => 'BCA',
                'deskripsi' => 'Transfer Bank BCA - Pembayaran melalui transfer ke rekening BCA.',
            ],
            [
                'nama' => 'Mandiri',
                'deskripsi' => 'Transfer Bank Mandiri - Pembayaran melalui transfer ke rekening Mandiri.',
            ],
            [
                'nama' => 'BRI',
                'deskripsi' => 'Transfer Bank BRI - Pembayaran melalui transfer ke rekening BRI.',
            ],
            [
                'nama' => 'GoPay',
                'deskripsi' => 'GoPay - Pembayaran digital melalui aplikasi Gojek.',
            ],
            [
                'nama' => 'OVO',
                'deskripsi' => 'OVO - Pembayaran digital melalui aplikasi OVO.',
            ],
            [
                'nama' => 'DANA',
                'deskripsi' => 'DANA - Pembayaran digital melalui aplikasi DANA.',
            ],
            [
                'nama' => 'ShopeePay',
                'deskripsi' => 'ShopeePay - Pembayaran digital melalui aplikasi Shopee.',
            ],
            [
                'nama' => 'LinkAja',
                'deskripsi' => 'LinkAja - Pembayaran digital melalui aplikasi LinkAja.',
            ],
            [
                'nama' => 'QRIS',
                'deskripsi' => 'QRIS - Pembayaran menggunakan QR Code Indonesia Standard.',
            ],
        ];

        foreach ($tipePembayaran as $tipe) {
            TipePembayaran::create($tipe);
        }
    }
}
