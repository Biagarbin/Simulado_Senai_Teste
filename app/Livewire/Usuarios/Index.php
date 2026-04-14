<?php

namespace App\Livewire\Usuarios;

use Livewire\Component;

class Usuarios extends Component
{
   public function delete($id)
    {
        Usuarios::find($id)->delete();
        session()->flash('message', "usuarios deletado");
    }
   
    public function render()
    {
        $usuarios = Usuarios::all();
        return view('livewire.usuarios.usuarios-index', compact('usuarios'));
    }
}
