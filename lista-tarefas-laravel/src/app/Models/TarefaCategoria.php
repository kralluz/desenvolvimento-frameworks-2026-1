<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TarefaCategoria extends Model
{
    protected $table = 'tarefas_categorias';
    
    protected $fillable = ['nome', 'cor', 'descricao'];

    /**
     * Relacionamento: uma categoria pode ter várias tarefas
     */
    public function tarefas(): HasMany
    {
        return $this->hasMany(Tarefa::class, 'tarefa_categoria_id');
    }
}
