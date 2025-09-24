<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'name' => 'Basreng',
            'description' => 'Basreng adalah singkatan dari bakso goreng, camilan populer di Indonesia yang terbuat dari bakso yang digoreng hingga renyah.',
            'price' => 3000,
            'stock' => 1000,
        ]);
    }
}
