<?php

namespace App\Livewire;

use Livewire\Component;

class Produtos extends Component
{
    public function store()
    {
       Produtos::create([
            'id_produto' =>$this->id_produto,
            'nome' =>$this->nome,
            'descricao' =>$this->descricao,
            'quantidade' =>$this->quantidade,
            'estoque_minimo'=>$this->estoque_minimo,
            'data_cadastro'=>$this->data_cadastro,
            
        ]);

        session()->flash('success', 'produto cadastrado');
        return redirect()->route('produto.index');
    }

    public function render()
    {
        return view('livewire.produtos.produtos-create');

    }
}
