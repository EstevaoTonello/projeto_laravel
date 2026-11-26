<?php

namespace Database\Seeders;

use App\Models\Plataforma;
use Illuminate\Database\Seeder;

class PlataformaSeeder extends Seeder
{
    public function run(): void
    {
        $plataformas = [
            ['nome' => 'PC', 'fabricante' => 'Diversos'],
            ['nome' => 'PlayStation 5', 'fabricante' => 'Sony'],
            ['nome' => 'Xbox Series X', 'fabricante' => 'Microsoft'],
            ['nome' => 'Nintendo Switch', 'fabricante' => 'Nintendo'],
        ];

        foreach ($plataformas as $plataforma) {
            Plataforma::firstOrCreate(['nome' => $plataforma['nome']], $plataforma);
        }
    }
}