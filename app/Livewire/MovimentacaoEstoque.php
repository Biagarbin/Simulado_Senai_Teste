<?php

namespace App\Livewire;

use Livewire\Component;

class MovimentacaoEstoque extends Component
{
    public function store()
    {
        MovimentacaoEstoque::create([
            'id_movimentacao' =>$this->id_movimentacao,
            'id_produto' => $this->id_produto,
            'tipo_movimentacao' =>$this->tipo_movimentacao,
            'quantidade' =>$this->quantidade,
            'data_movimentacao' =>$this->data_movimentacao,

        ]);

        session()->flash('success', 'movimentacao_estoque cadastrado');
        return redirect()->route('movimentacao_estoque.index');
    }
    public function render()
    {
        return view('livewire.movimentacao_estoque.movimentacao_estoque-create');
    }
}
