<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dosen;
use App\Models\Mahasiswa;

class DosenMahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosen1 = Dosen::create([
            'nama' => 'Dr. Andi Wijaya',
            'nipd' => 'D12345678'
        ]);

        $dosen2 = Dosen::create([
            'nama' => 'Prof. Siti Aminah',
            'nipd' => 'D87654321'
        ]);

        //Tambahkan mahasiswa dan hubungkan dengan dosen
        $dosen1->mahasiswas()->createMany([
            ['nama' => 'Budi Santoso', 'nim' => 'M001'],
            ['nama' => 'Ani Lestari', 'nim' => 'M002'],
        ]);
        $dosen2->mahasiswas()->createMany([
            ['nama' => 'Citra Dewi', 'nim' => 'M003'],
            ['nama' => 'Dedi Kurniawan', 'nim' => 'M004'],
        ]);
    }
}
