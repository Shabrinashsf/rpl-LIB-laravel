<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        $prodis = [
            ['id' => '38b55dcb-be74-443e-9cc2-79e1e4755f25', 'name' => 'Teknik Informatika'],
            ['id' => 'e8649ee3-b4df-4c3e-b058-e9eb4e6b6611', 'name' => 'Rekayasa Perangkat Lunak'],
            ['id' => '3a7d9b4d-6836-4232-9dc2-be70d08a14cd', 'name' => 'Rekayasa Kecerdasan Artificial'],
        ];

        foreach ($prodis as $prodi) {
            Prodi::firstOrCreate(
                ['id' => $prodi['id']],
                ['name' => $prodi['name']]
            );
        }
    }
}