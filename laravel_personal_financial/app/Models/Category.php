<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    //

    use HasFactory;

    // Opcional: o Laravel já infere 'expenses' automaticamente pelo nome da classe
    protected $table = 'categories';

    // Colunas permitidas para preenchimento em massa (create / update)
    protected $fillable = [
        'description',        
        'income',
        'fixed',
        'installmented',
    ];

    // Conversão automática de tipos ao ler/salvar no banco
    protected function casts(): array
    {
        return [
            'income' => 'boolean',
            'fixed' => 'boolean',
            'installmented' => 'boolean',
        ];
    }

}
