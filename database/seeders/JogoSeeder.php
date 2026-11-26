<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Desenvolvedora;
use App\Models\Jogo;
use App\Models\Plataforma;
use Illuminate\Database\Seeder;

class JogoSeeder extends Seeder
{
    public function run(): void
    {
        $jogos = [
            ['titulo' => 'The Witcher 3: Wild Hunt', 'descricao' => 'RPG de mundo aberto com o caçador de monstros Geralt.', 'preco' => 79.99, 'data_lancamento' => '2015-05-19', 'categoria' => 'RPG', 'desenvolvedora' => 'CD Projekt Red', 'plataforma' => 'PC'],
            ['titulo' => 'Red Dead Redemption 2', 'descricao' => 'Aventura no velho oeste com mundo aberto.', 'preco' => 199.90, 'data_lancamento' => '2018-10-26', 'categoria' => 'Aventura', 'desenvolvedora' => 'Rockstar Games', 'plataforma' => 'Xbox Series X'],
            ['titulo' => 'Elden Ring', 'descricao' => 'RPG de ação em um vasto mundo aberto.', 'preco' => 229.90, 'data_lancamento' => '2022-02-25', 'categoria' => 'RPG', 'desenvolvedora' => 'FromSoftware', 'plataforma' => 'PlayStation 5'],
            ['titulo' => 'The Legend of Zelda: Breath of the Wild', 'descricao' => 'Exploração livre pelo reino de Hyrule.', 'preco' => 299.00, 'data_lancamento' => '2017-03-03', 'categoria' => 'Aventura', 'desenvolvedora' => 'Nintendo', 'plataforma' => 'Nintendo Switch'],
            ['titulo' => 'God of War', 'descricao' => 'Kratos e seu filho em uma jornada pela mitologia nórdica.', 'preco' => 149.90, 'data_lancamento' => '2018-04-20', 'categoria' => 'Ação', 'desenvolvedora' => 'Santa Monica Studio', 'plataforma' => 'PlayStation 5'],
            ['titulo' => 'Minecraft', 'descricao' => 'Construção e sobrevivência em mundo de blocos.', 'preco' => 99.90, 'data_lancamento' => '2011-11-18', 'categoria' => 'Sobrevivência', 'desenvolvedora' => 'Mojang', 'plataforma' => 'PC'],
            ['titulo' => 'Resident Evil 4', 'descricao' => 'Remake do clássico de terror e sobrevivência.', 'preco' => 249.90, 'data_lancamento' => '2023-03-24', 'categoria' => 'Terror', 'desenvolvedora' => 'Capcom', 'plataforma' => 'Xbox Series X'],
        ];

        foreach ($jogos as $jogo) {
            Jogo::firstOrCreate(
                ['titulo' => $jogo['titulo']],
                [
                    'descricao' => $jogo['descricao'],
                    'preco' => $jogo['preco'],
                    'data_lancamento' => $jogo['data_lancamento'],
                    'categoria_id' => Categoria::where('nome', $jogo['categoria'])->value('id'),
                    'desenvolvedora_id' => Desenvolvedora::where('nome', $jogo['desenvolvedora'])->value('id'),
                    'plataforma_id' => Plataforma::where('nome', $jogo['plataforma'])->value('id'),
                ]
            );
        }
    }
}