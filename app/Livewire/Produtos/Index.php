<?php

namespace App\Livewire\Produtos;

use Livewire\Component;

class Produtos extends Component
{
    public function delete($id)
    {
        Produtos::find($id)->delete();
        session()->flash('message', "produtos deletado");
    }
   
    public function render()
    {
        $produtos= Produtos::all();
        return view('livewire.produtos.produtos-index', compact('produtos'));
    }
}