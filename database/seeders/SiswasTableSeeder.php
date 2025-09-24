<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama_lengkap' => 'Ilman Abidullah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2000-01-01',
                'kelas' => '11 RPL 1',
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2000-02-02',
                'kelas' => '11 RPL 1',
            ],
            [
                'nama_lengkap' => 'Siti Nurhaliza',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2000-03-03',
                'kelas' => '11 RPL 1',
            ],
            [
                'nama_lengkap' => 'Ani Wijaya',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2000-04-04',
                'kelas' => '11 RPL 1',
            ],
            [
                'nama_lengkap' => 'Rina Amelia',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2000-05-05',
                'kelas' => '11 RPL 1',
            ],
        ]);
    }
}
