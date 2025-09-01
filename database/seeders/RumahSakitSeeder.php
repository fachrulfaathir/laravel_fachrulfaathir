<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RumahSakitSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RumahSakit::create([
            'nama' => 'RS Harapan',
            'alamat' => 'Jl. Merdeka No.1',
            'email' => 'info@rsharapan.com',
            'telepon' => '021123456'
        ]);

        \App\Models\RumahSakit::create([
            'nama' => 'RS Sehat',
            'alamat' => 'Jl. Sehat No.2',
            'email' => 'contact@rssehat.com',
            'telepon' => '021987654'
        ]);
    }
}
