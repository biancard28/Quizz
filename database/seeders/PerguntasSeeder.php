<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pergunta;

class PerguntasSeeder extends Seeder
{
    public function run(): void
    {
        Pergunta::create([
            'texto' => 'Qual é o nome do personagem principal em "O Rei Leão"?',
            'opcao_a' => 'Mufasa',
            'opcao_b' => 'Simba',
            'opcao_c' => 'Scar',
            'opcao_d' => 'Nala',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "A Pequena Sereia", qual é o nome da vilã do filme?',
            'opcao_a' => 'Úrsula',
            'opcao_b' => 'Malévola',
            'opcao_c' => 'Rainha Má',
            'opcao_d' => 'Cruella',
            'resposta_correta' => 'A',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o brinquedo preferido de Andy em "Toy Story"?',
            'opcao_a' => 'Buzz Lightyear',
            'opcao_b' => 'Woody',
            'opcao_c' => 'Rex',
            'opcao_d' => 'Sr. Cabeça de Batata',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Frozen", qual é o nome da irmã da Elsa?',
            'opcao_a' => 'Anna',
            'opcao_b' => 'Moana',
            'opcao_c' => 'Aurora',
            'opcao_d' => 'Bela',
            'resposta_correta' => 'A',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual destes filmes é da Pixar e não da Disney clássica?',
            'opcao_a' => 'A Bela e a Fera',
            'opcao_b' => 'Aladdin',
            'opcao_c' => 'Procurando Nemo',
            'opcao_d' => 'Cinderela',
            'resposta_correta' => 'C',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome da princesa que tem um tigre chamado Rajah?',
            'opcao_a' => 'Ariel',
            'opcao_b' => 'Jasmine',
            'opcao_c' => 'Bela',
            'opcao_d' => 'Tiana',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Branca de Neve", quantos anões acompanham a princesa?',
            'opcao_a' => 'Cinco',
            'opcao_b' => 'Seis',
            'opcao_c' => 'Sete',
            'opcao_d' => 'Oito',
            'resposta_correta' => 'C',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do robô protagonista de "WALL-E"?',
            'opcao_a' => 'EVE',
            'opcao_b' => 'WALL-E',
            'opcao_c' => 'R2-D2',
            'opcao_d' => 'BB-8',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Up - Altas Aventuras", qual é o nome do menino escoteiro?',
            'opcao_a' => 'Carl',
            'opcao_b' => 'Russell',
            'opcao_c' => 'Kevin',
            'opcao_d' => 'Doug',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual princesa Disney tem como melhor amigo um crocodilo que toca trompete?',
            'opcao_a' => 'Tiana',
            'opcao_b' => 'Rapunzel',
            'opcao_c' => 'Aurora',
            'opcao_d' => 'Merida',
            'resposta_correta' => 'A',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Os Incríveis", qual é o poder da Violeta?',
            'opcao_a' => 'Super força',
            'opcao_b' => 'Elasticidade',
            'opcao_c' => 'Invisibilidade e campo de força',
            'opcao_d' => 'Velocidade',
            'resposta_correta' => 'C',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do camaleão companheiro de Rapunzel em "Enrolados"?',
            'opcao_a' => 'Pascal',
            'opcao_b' => 'Maximus',
            'opcao_c' => 'Olaf',
            'opcao_d' => 'Mushu',
            'resposta_correta' => 'A',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Moana", qual é o nome do semideus que a acompanha?',
            'opcao_a' => 'Maui',
            'opcao_b' => 'Hércules',
            'opcao_c' => 'Zeus',
            'opcao_d' => 'Tui',
            'resposta_correta' => 'A',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual destes filmes mostra uma família de super-heróis?',
            'opcao_a' => 'Divertida Mente',
            'opcao_b' => 'Os Incríveis',
            'opcao_c' => 'Carros',
            'opcao_d' => 'Valente',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do peixe azul amigo do Nemo?',
            'opcao_a' => 'Marlin',
            'opcao_b' => 'Bruce',
            'opcao_c' => 'Dory',
            'opcao_d' => 'Coral',
            'resposta_correta' => 'C',
            'pontos' => 1,
        ]);

        // 🌟 Novas perguntas
        Pergunta::create([
            'texto' => 'Em "Encanto", qual é o nome da protagonista sem poderes mágicos?',
            'opcao_a' => 'Isabela',
            'opcao_b' => 'Mirabel',
            'opcao_c' => 'Luisa',
            'opcao_d' => 'Dolores',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Divertida Mente", qual é a emoção que comanda Riley no início do filme?',
            'opcao_a' => 'Raiva',
            'opcao_b' => 'Medo',
            'opcao_c' => 'Alegria',
            'opcao_d' => 'Tristeza',
            'resposta_correta' => 'C',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do carro vermelho protagonista de "Carros"?',
            'opcao_a' => 'Mate',
            'opcao_b' => 'Relâmpago McQueen',
            'opcao_c' => 'Doc Hudson',
            'opcao_d' => 'Sally',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Zootopia", qual é a profissão da coelha Judy Hopps?',
            'opcao_a' => 'Chef de cozinha',
            'opcao_b' => 'Policial',
            'opcao_c' => 'Cantora',
            'opcao_d' => 'Jornalista',
            'resposta_correta' => 'B',
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome da princesa arqueira do filme "Valente"?',
            'opcao_a' => 'Merida',
            'opcao_b' => 'Anna',
            'opcao_c' => 'Rapunzel',
            'opcao_d' => 'Moana',
            'resposta_correta' => 'A',
            'pontos' => 1,
        ]);
    }
}
