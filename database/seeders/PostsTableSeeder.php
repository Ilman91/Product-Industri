<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            [
                'title' => 'Judul Postingan Pertama',
                'content' => 'Ini adalah isi dari postingan pertama.',
            ],
            [
                'title' => 'Judul Postingan Kedua',
                'content' => 'Ini adalah isi dari postingan kedua.',
            ],
        ]);
    }
}
