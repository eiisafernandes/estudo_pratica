<?php

namespace Database\Seeders;

use App\Models\Movimentacao;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovimentacaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movimentacao::create([
            'produto_id' => 2,
            'tipo' => 'entrada',
            'quantidade' => 2,
            'data_movimentacao' => '2025-10-23'
        ]);

        Movimentacao::create([
            'produto_id' => 3,
            'tipo' => 'saida',
            'quantidade' => 1,
            'data_movimentacao' => '2025-10-10'
        ]);

        Movimentacao::create([
            'produto_id' => 1,
            'tipo' => 'saida',
            'quantidade' => 3,
            'data_movimentacao' => '2025-11-14'
        ]);
    }
}
