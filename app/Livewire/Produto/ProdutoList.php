<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoList extends Component
{
    public $search = '';   
    public $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''], 
        'perPage' => ['except' => 10]
    ];

    public function render()
    {
        $produtos = Produto::all();
        $produtos = Produto::where('nome', 'like', "%{$this->search}%")->paginate(15);

        return view('livewire.produto.produto-list', compact('produtos'));
    }

    public function excluir($id){
        $produto = Produto::find($id);
        if($produto != null){
            $produto->delete();
        }

        session()->flash('success', 'Produto deletado com sucesso');
    }
}
