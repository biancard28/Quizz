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
            'cor_fundo' => '#FFA500', // laranja/amarelo
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "A Pequena Sereia", qual é o nome da vilã do filme?',
            'opcao_a' => 'Úrsula',
            'opcao_b' => 'Malévola',
            'opcao_c' => 'Rainha Má',
            'opcao_d' => 'Cruella',
            'resposta_correta' => 'A',
            'cor_fundo' => '#1E90FF', // azul oceano
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o brinquedo preferido de Andy em "Toy Story"?',
            'opcao_a' => 'Buzz Lightyear',
            'opcao_b' => 'Woody',
            'opcao_c' => 'Rex',
            'opcao_d' => 'Sr. Cabeça de Batata',
            'resposta_correta' => 'B',
            'cor_fundo' => '#FFD700', // amarelo
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Frozen", qual é o nome da irmã da Elsa?',
            'opcao_a' => 'Anna',
            'opcao_b' => 'Moana',
            'opcao_c' => 'Aurora',
            'opcao_d' => 'Bela',
            'resposta_correta' => 'A',
            'cor_fundo' => '#87CEFA', // azul gelado
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual destes filmes é da Pixar e não da Disney clássica?',
            'opcao_a' => 'A Bela e a Fera',
            'opcao_b' => 'Aladdin',
            'opcao_c' => 'Procurando Nemo',
            'opcao_d' => 'Cinderela',
            'resposta_correta' => 'C',
            'cor_fundo' => '#20B2AA', // azul/turquesa
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome da princesa que tem um tigre chamado Rajah?',
            'opcao_a' => 'Ariel',
            'opcao_b' => 'Jasmine',
            'opcao_c' => 'Bela',
            'opcao_d' => 'Tiana',
            'resposta_correta' => 'B',
            'cor_fundo' => '#8A2BE2', // roxo
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Branca de Neve", quantos anões acompanham a princesa?',
            'opcao_a' => 'Cinco',
            'opcao_b' => 'Seis',
            'opcao_c' => 'Sete',
            'opcao_d' => 'Oito',
            'resposta_correta' => 'C',
            'cor_fundo' => '#FFB6C1', // rosa
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do robô protagonista de "WALL-E"?',
            'opcao_a' => 'EVE',
            'opcao_b' => 'WALL-E',
            'opcao_c' => 'R2-D2',
            'opcao_d' => 'BB-8',
            'resposta_correta' => 'B',
            'cor_fundo' => '#D3D3D3', // cinza
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Up - Altas Aventuras", qual é o nome do menino escoteiro?',
            'opcao_a' => 'Carl',
            'opcao_b' => 'Russell',
            'opcao_c' => 'Kevin',
            'opcao_d' => 'Doug',
            'resposta_correta' => 'B',
            'cor_fundo' => '#FFA07A', // laranja balões
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual princesa Disney tem como melhor amigo um crocodilo que toca trompete?',
            'opcao_a' => 'Tiana',
            'opcao_b' => 'Rapunzel',
            'opcao_c' => 'Aurora',
            'opcao_d' => 'Merida',
            'resposta_correta' => 'A',
            'cor_fundo' => '#32CD32', // verde
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Os Incríveis", qual é o poder da Violeta?',
            'opcao_a' => 'Super força',
            'opcao_b' => 'Elasticidade',
            'opcao_c' => 'Invisibilidade e campo de força',
            'opcao_d' => 'Velocidade',
            'resposta_correta' => 'C',
            'cor_fundo' => '#FF4500', // vermelho vibrante
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do camaleão companheiro de Rapunzel em "Enrolados"?',
            'opcao_a' => 'Pascal',
            'opcao_b' => 'Maximus',
            'opcao_c' => 'Olaf',
            'opcao_d' => 'Mushu',
            'resposta_correta' => 'A',
            'cor_fundo' => '#ADFF2F', // verde claro
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em "Moana", qual é o nome do semideus que a acompanha?',
            'opcao_a' => 'Maui',
            'opcao_b' => 'Hércules',
            'opcao_c' => 'Zeus',
            'opcao_d' => 'Tui',
            'resposta_correta' => 'A',
            'cor_fundo' => '#1E90FF', // azul oceano
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual destes filmes mostra uma família de super-heróis?',
            'opcao_a' => 'Divertida Mente',
            'opcao_b' => 'Os Incríveis',
            'opcao_c' => 'Carros',
            'opcao_d' => 'Valente',
            'resposta_correta' => 'B',
            'cor_fundo' => '#FF6347', // vermelho/laranja
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o nome do peixe azul amigo do Nemo?',
            'opcao_a' => 'Marlin',
            'opcao_b' => 'Bruce',
            'opcao_c' => 'Dory',
            'opcao_d' => 'Coral',
            'resposta_correta' => 'C',
            'cor_fundo' => '#00BFFF', // azul oceano
            'pontos' => 1,
        ]);
    }
}
