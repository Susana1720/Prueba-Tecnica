<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategoriasSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('articulos_categorias')->insert([
            [
                'categoria' => 'Tecnologia',
            ],
            [
                'categoria' => 'Joyas',
            ],
            [
                'categoria' => 'Eletrodomesticos',
            ]
        ]);
    }
}
