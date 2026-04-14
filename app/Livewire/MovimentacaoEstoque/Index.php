<?php

namespace App\Livewire\MovimentacaoEstoque;
use App\Models\Movimentação_Estoque;
use Livewire\Component;

class Movimentacao_Estoque extends Component
{
    public function delete($id)
    {
        Movimentacao_Estoque::find($id)->delete();
        session()->flash('message', "movimento_estoque deletado");
    }
   
    public function render()
    {
        $movimentacao_estoque = Movimentacao_Estoque::all();
        return view('livewire.moviemnto_estoque.movimento_estoque-index', compact('movimento_estoque'));
    }
}