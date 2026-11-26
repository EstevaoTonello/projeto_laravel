<?php

namespace Database\Seeders;

use App\Models\Desenvolvedora;
use Illuminate\Database\Seeder;

class DesenvolvedoraSeeder extends Seeder
{
    public function run(): void
    {
        $desenvolvedoras = [
            ['nome' => 'CD Projekt Red', 'pais' => 'Polônia', 'ano_fundacao' => 1994],
            ['nome' => 'Rockstar Games', 'pais' => 'Estados Unidos', 'ano_fundacao' => 1998],
            ['nome' => 'FromSoftware', 'pais' => 'Japão', 'ano_fundacao' => 1986],
            ['nome' => 'Nintendo', 'pais' => 'Japão', 'ano_fundacao' => 1889],
            ['nome' => 'Santa Monica Studio', 'pais' => 'Estados Unidos', 'ano_fundacao' => 1999],
            ['nome' => 'Mojang', 'pais' => 'Suécia', 'ano_fundacao' => 2009],
            ['nome' => 'Capcom', 'pais' => 'Japão', 'ano_fundacao' => 1979],
        ];

        foreach ($desenvolvedoras as $dev) {
            Desenvolvedora::firstOrCreate(['nome' => $dev['nome']], $dev);
        }
    }
}