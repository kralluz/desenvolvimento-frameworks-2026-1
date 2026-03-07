<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarefa extends Model
{
    protected $fillable = ['titulo', 'descricao', 'status', 'tarefa_categoria_id'];

    /**
     * Relacionamento: uma tarefa pertence a uma categoria
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(TarefaCategoria::class, 'tarefa_categoria_id');
    }
}
