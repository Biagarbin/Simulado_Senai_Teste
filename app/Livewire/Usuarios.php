<?php


use Livewire\Component;

class Usuarios extends Component
{
    public $id_produto;
    public $nome;
    public $email;
    public $senha;

    public function store()
    {
        Usuarios::create([
            'id_produto' =>$this->id_produto,
            'nome' =>$this->nome,
            'email' =>$this->email,
            'senha' =>$this->senha,
        ]);

        session()->flash('success', 'Usuário cadastrado');
        return redirect()->route('usuario.index');
    }

    public function render()
    {
        return view('livewire.usuario.usuario-create');
    }
}