<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use App\Models\Produtos;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $produtoId;
    public $nome;
    public $quantidade;
    public $preco;

    protected $rules = [
        'nome'=> 'required|max:80|min:5',
        'quantidade'=> 'required',
        'preco'=>'required|decimal:2'
    ];

    protected $messages = [
        'nome.required'=> 'O campo é obrigatório.',
        'nome.max'=> 'O máximo de caracteres são 80.',
        'nome.min'=> 'O máximo de caracteres são 5.',
        'quantidade'=> 'O campo é obrigatório.',
        'preco.required'=> 'O campo é obrigatório.',
        'preco.decimal'=> 'O preço está na forma incorreta.'
    ];

    public function mount($id){
    
        $this->produtoId = $id;
        $produto = Produto::find($this->produtoId);

        if($produto){
            $this->nome = $produto->nome;
            $this->quantidade = $produto->quantidade;
            $this->preco = $produto->preco;
        }
    }

    public function salvar(){
        $this->validate();

        $produto = Produto::find($this->produtoId);

        $produto->nome = $this->nome;
        $produto->quantidade = $this->quantidade;
        $produto->preco = $this->preco;
        $produto->save();

        session()->regenerate();
        return redirect()->route('produto.index');
        session()->flash('success', 'Editado');
        

    }

    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
