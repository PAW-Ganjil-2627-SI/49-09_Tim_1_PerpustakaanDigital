<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::firstOrCreate(
            ['nama_supplier' => 'CV Sumber Buku'],
            [
                'kontak_sales' => '081234567893',
                'alamat' => 'Jakarta',
                'wilayah_asal' => 'DKI Jakarta',
            ]
        );

        Supplier::firstOrCreate(
            ['nama_supplier' => 'PT Mitra Pustaka'],
            [
                'kontak_sales' => '081234567894',
                'alamat' => 'Bandung',
                'wilayah_asal' => 'Jawa Barat',
            ]
        );

        Supplier::firstOrCreate(
            ['nama_supplier' => 'CV Pustaka Jaya'],
            [
                'kontak_sales' => '081234567897',
                'alamat' => 'Surabaya',
                'wilayah_asal' => 'Jawa Timur',
            ]
        );

        Supplier::firstOrCreate(
            ['nama_supplier' => 'PT Buku Nusantara'],
            [
                'kontak_sales' => '081234567898',
                'alamat' => 'Semarang',
                'wilayah_asal' => 'Jawa Tengah',
            ]
        );

        Supplier::firstOrCreate(
            ['nama_supplier' => 'CV Sinar Ilmu'],
            [
                'kontak_sales' => '081234567899',
                'alamat' => 'Yogyakarta',
                'wilayah_asal' => 'DI Yogyakarta',
            ]
        );
    }
}