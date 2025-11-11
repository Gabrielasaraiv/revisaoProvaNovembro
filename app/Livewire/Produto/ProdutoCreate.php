<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use App\Models\Produtos;
use Livewire\Component;

class ProdutoCreate extends Component
{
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

    public function store(){
        $this->validate();

        Produto::create([
            'nome'=> $this->nome,
            'quantidade'=> $this->quantidade,
            'preco'=>$this->preco
        ]);

        session()->flash('success', 'Produto Cadastrado.');
        return redirect()->route('produto.index');

    }

    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
