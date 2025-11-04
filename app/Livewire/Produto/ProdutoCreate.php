<?php

namespace App\Livewire\Produto;

use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome, $descricao, $preco, $quantidade, $quantidade_minima;

    protected $rules = [
        'nome' => 'required',
        'preco' => 'required',
        'quantidade' => 'required',
        'quantidade_minima' => 'required'
    ];

    protected $messages = [
        'nome.required' => 'O campo deve ser obrigatório',
        'preco.required' => 'O campo deve ser obrigatório',
        'quantidade.required' => 'O campo deve ser obrigatório',
        'quantidade_minima.required' => 'O campo deve ser obrigatório'
    ];

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
