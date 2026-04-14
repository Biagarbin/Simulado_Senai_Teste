<?php

namespace App\Livewire\MovimentacaoEstoque;

use Livewire\Component;

class Edit extends Component
{
    public $id_produto;
    public $id_movimentacao;
    public $tipo_movimentacao;
    public $quantidade;
    public $data_movimentacao;
    

    public function mount($id)
    {
        $movimentacao_estoque = Movimentacao_Estoque::find($id);
        if(!$movimentacao_estoque)  {
            session()->flash('error', 'movimentacao_estoque localizado');
            return redirect()->route('movimentacao.index');
        
    }

    $this->id_produto = $movimentacao_estoque->id_produto;

    }
    public function render()
    {
        return view('livewire.movimentacao_estoque.edit');
    }
}
