<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimentação_Estoque extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_movimentacao',
        'id_produto',
        'tipo_movimentacao ',
        'quantidade',
        'data_movimentacao',

    ];
}
