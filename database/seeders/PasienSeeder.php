<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Merpati No. 12',
                'rumah_sakit_id' => 1,
                'no_telp' => '081234567890'
            ],
            [
                'nama' => 'Siti Aminah',
                'alamat' => 'Jl. Kenanga No. 45',
                'rumah_sakit_id' => 1,
                'no_telp' => '081298765432'
            ],
            [
                'nama' => 'Andi Wijaya',
                'alamat' => 'Jl. Anggrek No. 5',
                'rumah_sakit_id' => 1,
                'no_telp' => '081377788899'
            ]
        ];

        foreach ($data as $pasien) {
            Pasien::create($pasien);
        }
    }
}
