@extends('layouts.app')

@section('title', 'Lista de Categorias')

@section('content')

<div class="actions">
    <a href="{{ route('tarefas_categorias.create') }}" class="btn">
        Nova categoria
    </a>
</div>

<div>
    @forelse($categorias as $categoria)
    <div class="card">
        <div style="display: flex; align-items: center; gap: 15px;">
            @if($categoria->cor)
            <div class="color-preview" style="background-color: {{ $categoria->cor }};"></div>
            @endif
            <div style="flex: 1;">
                <div class="card-header">{{ $categoria->nome }}</div>
                <div class="card-body">
                    <p>{{ $categoria->descricao }}</p>
                    <small style="color: #999;">{{ $categoria->tarefas_count }} tarefa(s)</small>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('tarefas_categorias.show', $categoria) }}" class="btn btn-small btn-secondary">Ver</a>
            <a href="{{ route('tarefas_categorias.edit', $categoria) }}" class="btn btn-small">Editar</a>
            <form method="POST" action="{{ route('tarefas_categorias.destroy', $categoria) }}" onsubmit="return confirm('Remover esta categoria?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-small btn-danger">Remover</button>
            </form>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <p>Nenhuma categoria cadastrada ainda</p>
    </div>
    @endforelse
</div>
@endsection
