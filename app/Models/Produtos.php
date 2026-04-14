<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produtos extends Model
{
    protected $fillable = [

        'id_produto',
        'nome',
        'descricao',
        'quantidade',
        'estoque_minimo',
        'data_cadastro',
    ];
}
