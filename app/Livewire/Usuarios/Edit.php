<?php

namespace App\Livewire\Usuarios;

use App\Models\Usuarios;
use Livewire\Component;

class Edit extends Component
{
    public $id_produto;
    public $nome;
    public $email; 
    public $senha;

    public function mount($id)
    {
        $usuarios = Usuarios::find($id);
        if(!$usuarios)  {
            session()->flash('error', 'usuarios localizados');
            return redirect()->route('usuarios.index');
        
    }

    $this->id_produto = $usuarios->id_produto;

    }
    public function render()
    {
        return view('livewire.usuarios.edit');
    }
}
