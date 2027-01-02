<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Expense extends Model
{
    use HasFactory;

    //
    // Opcional: o Laravel já infere 'expenses' automaticamente pelo nome da classe
    protected $table = 'expenses';

    // Colunas permitidas para preenchimento em massa (create / update)
    protected $fillable = [
        'user_id',
        'category_id',
        'description',
        'amount',
        'paid_date',
        'due_date',
        'is_paid',
        'notes',
        'installment_numbers',
        'installment',
        'test',
    ];

    // Conversão automática de tipos ao ler/salvar no banco
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_date' => 'date',
            'due_date' => 'date',
            'is_paid' => 'boolean',
            'test' => 'boolean',
            'installment_numbers' => 'integer',
            'installment' => 'integer',
        ];
    }

    // Relacionamento: Uma despesa pertence a um usuário
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relacionamento: Uma despesa pertence a uma categoria
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }


}
