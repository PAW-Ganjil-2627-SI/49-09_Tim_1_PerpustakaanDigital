<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penerbit;

class PenerbitSeeder extends Seeder
{
    public function run(): void
    {
        Penerbit::firstOrCreate(
            ['nama_penerbit' => 'Gramedia'],
            [
                'kontak_sales' => '081234567890',
                'alamat' => 'Jakarta Selatan',
                'wilayah_asal' => 'Jakarta',
            ]
        );

        Penerbit::firstOrCreate(
            ['nama_penerbit' => 'Erlangga'],
            [
                'kontak_sales' => '081234567891',
                'alamat' => 'Bandung',
                'wilayah_asal' => 'Jawa Barat',
            ]
        );

        Penerbit::firstOrCreate(
            ['nama_penerbit' => 'Deepublish'],
            [
                'kontak_sales' => '081234567892',
                'alamat' => 'Yogyakarta',
                'wilayah_asal' => 'DI Yogyakarta',
            ]
        );
        
        Penerbit::firstOrCreate(
            ['nama_penerbit' => 'Mizan Pustaka'],
            [
                'kontak_sales' => '081234567893',
                'alamat' => 'Bandung',
                'wilayah_asal' => 'Jawa Barat',
            ]
        );

        Penerbit::firstOrCreate(
            ['nama_penerbit' => 'Andi Publisher'],
            [
                'kontak_sales' => '081234567894',
                'alamat' => 'Yogyakarta',
                'wilayah_asal' => 'DI Yogyakarta',
            ]
        );
    }
}
