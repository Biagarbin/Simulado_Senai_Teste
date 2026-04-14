<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Usuarios;
use App\Livewire\Produtos;
use App\Livewire\MovimentacaoEstoque;

//Route::get('usuarios', Usuarios::class)->name('usuarios.index');
//Route::get('usuarios/edit/{id}', Usuarios::class)->name('usuarios.edit');

Route::get('produtos', Produtos::class)->name('produtos.index');
Route::get('produtos/edit/{id}', Produtos::class)->name('produtos.edit');

Route::get('movimentacao_estoque', MovimentacaoEstoque::class)->name('movimentacao_estoque.index');
Route::get('movimentacao_estoque/edit/{id}', MovimentacaoEstoque::class)->name('movimentacao_estoque.edit');
