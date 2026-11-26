<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nome' => 'Ação', 'descricao' => 'Jogos com foco em combate e reflexos rápidos.'],
            ['nome' => 'Aventura', 'descricao' => 'Exploração, narrativa e resolução de desafios.'],
            ['nome' => 'RPG', 'descricao' => 'Interpretação de personagens, evolução e escolhas.'],
            ['nome' => 'Terror', 'descricao' => 'Jogos de suspense e sobrevivência.'],
            ['nome' => 'Esporte', 'descricao' => 'Simulações de esportes e competições.'],
            ['nome' => 'Corrida', 'descricao' => 'Jogos de corrida e simulação automobilística.'],
            ['nome' => 'Estratégia', 'descricao' => 'Planejamento, gestão de recursos e tomada de decisão.'],
            ['nome' => 'Sobrevivência', 'descricao' => 'Coletar recursos, construir e sobreviver.'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(['nome' => $categoria['nome']], $categoria);
        }
    }
}