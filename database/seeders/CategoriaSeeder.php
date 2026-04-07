<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run()
    {
        DB::table('categoria')->insert([
            ['nombre_categoria' => 'General'],
            ['nombre_categoria' => 'Cocina'],
            ['nombre_categoria' => 'Baño'],
        ]);
    }
}