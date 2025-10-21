<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\Wali;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RelasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswa = Mahasiswa::create([
            'nama' => 'Ilman Fauzi',
            'nim' => '202310370311123',
        ]);

        Wali::create([
            'nama' => 'Bapak Fauzi',
            'id_mahasiswa' => $mahasiswa->id,
        ]);
    }
}
