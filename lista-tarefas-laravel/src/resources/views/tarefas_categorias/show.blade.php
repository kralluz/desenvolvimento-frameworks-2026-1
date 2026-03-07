@extends('layouts.app')
@section('title', 'Detalhes da Categoria')

@section('content')
<div class="card">
    <div class="info-row">
        <span>Nome:</span> {{ $tarefasCategoria->nome }}
    </div>
    @if($tarefasCategoria->cor)
    <div class="info-row">
        <span>Cor:</span> 
        <div class="color-preview" style="background-color: {{ $tarefasCategoria->cor }};"></div>
        {{ $tarefasCategoria->cor }}
    </div>
    @endif
    <div class="info-row">
        <span>Descrição:</span> {{ $tarefasCategoria->descricao }}
    </div>
</div>

<hr>

<div>
    <h3>Tarefas nesta categoria ({{ $tarefasCategoria->tarefas->count() }})</h3>
    @forelse($tarefasCategoria->tarefas as $tarefa)
        <div class="card">
            <div class="card-header">{{ $tarefa->titulo }}</div>
            <div class="card-body">
                <p>{{ $tarefa->descricao }}</p>
                <span class="badge status-{{ $tarefa->status }}">{{ ucfirst($tarefa->status) }}</span>
            </div>
            <div class="card-footer">
                <a href="{{ route('tarefas.show', $tarefa) }}" class="btn btn-small">Ver tarefa</a>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>Nenhuma tarefa nesta categoria ainda.</p>
        </div>
    @endforelse
</div>

<div class="actions">
    <a href="{{ route('tarefas_categorias.edit', $tarefasCategoria) }}" class="btn">Editar</a>
    <a href="{{ route('tarefas_categorias.index') }}" class="btn btn-secondary">Voltar</a>
</div>
@endsection
