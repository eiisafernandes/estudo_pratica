<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produto::create([
            'nome' => "Camisa",
            'descricao' => "jnkjcnksdc",
            'preco' => 30.50,
            'quantidade' => 20,
            'quantidade_minima' => 5
        ]);

        Produto::create([
            'nome' => "Calça",
            'descricao' => "jnkjcnksdc",
            'preco' => 50.00,
            'quantidade' => 30,
            'quantidade_minima' => 5
        ]);

        Produto::create([
            'nome' => "Boné",
            'descricao' => "jnkjcnksdc",
            'preco' => 15,
            'quantidade' => 50,
            'quantidade_minima' => 5
        ]);
    }
}
