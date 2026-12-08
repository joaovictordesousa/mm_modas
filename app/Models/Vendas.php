<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendas extends Model
{
    protected $fillable = [
        'user_id',
        'cliente_nome',
        'cliente_telefone',
        'cliente_documento',
        'forma_pagamento',
        'itens',
        'total',
        'observacoes',
    ];

    protected function casts(): array
    {
        return [
            'itens' => 'array',
            'total' => 'decimal:2',
        ];
    }
}
