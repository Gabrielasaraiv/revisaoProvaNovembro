<?php

namespace App\Livewire\Produto;

use App\Models\Produtos;
use Livewire\Component;

class ProdutoIndex extends Component
{
    public $search = '';

    public function render()
    {
        $produtos = Produtos::where('nome', 'like', '%'.$this->search. '%')->get();

        return view('livewire.produto.produto-index', compact('produtos'));
    }

    public function delete($produtosId)
{
    $produtos = Produtos::find($produtosId);

    if($produtos){
        $produtos->delete();
        session()->flash('success', 'Excluído');
    }
}}
