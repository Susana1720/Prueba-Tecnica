<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EstadosSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('articulos_estados')->insert([
            [
                'estado' => 'nuevo',
            ],
            [
                'estado' => ' semi-nuevo',
            ],
            [
                'estado' => 'defectuoso',
            ]
        ]);
    }
}
