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
    }
}