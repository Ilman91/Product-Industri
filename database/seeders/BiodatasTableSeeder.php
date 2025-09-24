<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiodatasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('biodatas')->delete();
        DB::table('biodatas')->insert([
            [
                'nama' => 'Ilman Abidullah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2008-07-23',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Bojong Malaka Indah, Baleendah, Bandung',
                'telepon' => '0881022890472',
                'email' => 'ilman@example.com',
            ],
            [
                'nama' => 'Rehan Ramadhan',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2000-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 0, Jakarta',
                'telepon' => '081234567890',
                'email' => 'Rehan@example.com',
            ],
            [
                'nama' => 'Jihad Putra',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2001-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 1, Jakarta',
                'telepon' => '081234567891',
                'email' => 'Jihad@example.com',
            ],
            [
                'nama' => 'Fakhri Ibnu',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2002-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 2, Jakarta',
                'telepon' => '081234567892',
                'email' => 'Fakhri@example.com',
            ],
            [
                'nama' => 'Davin Gahisan',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2003-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 3, Jakarta',
                'telepon' => '081234567893',
                'email' => 'Davin@example.com',
            ],
            [
                'nama' => 'Reihan Azka',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2004-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 4, Jakarta',
                'telepon' => '081234567894',
                'email' => 'Reihan@example.com',
            ],
            [
                'nama' => 'Dikri Nurrohmat',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2005-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 5, Jakarta',
                'telepon' => '081234567895',
                'email' => 'Dikri@example.com',
            ],
            [
                'nama' => 'Marsha Bara',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2006-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 6, Jakarta',
                'telepon' => '081234567896',
                'email' => 'Marsha@example.com',
            ],
            [
                'nama' => 'Teguh Firmansyah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2007-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 7, Jakarta',
                'telepon' => '081234567897',
                'email' => 'Teguh@example.com',
            ],
            [
                'nama' => 'Aliva Dian',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2008-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 8, Jakarta',
                'telepon' => '081234567898',
                'email' => 'Aliva@example.com',
            ],
            [
                'nama' => 'M Jauf',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-01-01',
                'tempat_lahir' => 'Jakarta',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 9, Jakarta',
                'telepon' => '081234567899',
                'email' => 'M Jauf@example.com',
            ],
        ]);
    }
}
