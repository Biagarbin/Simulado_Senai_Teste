<?php

namespace App\Livewire\Produtos;

use App\Models\Produtos;
use Livewire\Component;

class Edit extends Component
{
    public $id_produto;
    public $nome;
    public $descricao;
    public $quantidade;
    public $estoque_minimo;
    public $data_cadastro;

    public function mount($id)
    {
        $produtos = Produtos::find($id);
        if(!$produtos)  {
            session()->flash('error', 'produtos localizado');
            return redirect()->route('produtos.index');
        
    }

    $this->id_produto = $produtos->id_produto;

    }
    public function render()
    {
        return view('livewire.produtos.edit');
    }
}
