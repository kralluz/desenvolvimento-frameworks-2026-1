@extends('layouts.app')

@section('title', 'Lista de Tarefas')

@section('content')

<div class="actions">
    <a href="{{ route('tarefas.create') }}" class="btn">
        Nova tarefa
    </a>
</div>

<div>
    @forelse($tarefas as $tarefa)
    <div class="card">
        <div class="card-header">{{ $tarefa->titulo }}</div>
        <div class="card-body">
            <p>{{ $tarefa->descricao }}</p>
            <div style="margin-top: 10px;">
                <span class="badge status-{{ $tarefa->status }}">{{ ucfirst($tarefa->status) }}</span>
                @if($tarefa->categoria)
                    <span class="badge" style="background-color: {{ $tarefa->categoria->cor ?? '#6c757d' }}; color: white;">
                        {{ $tarefa->categoria->nome }}
                    </span>
                @endif
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('tarefas.show', $tarefa) }}" class="btn btn-small btn-secondary">Ver</a>
            <a href="{{ route('tarefas.edit', $tarefa) }}" class="btn btn-small">Editar</a>
            <form method="POST" action="{{ route('tarefas.destroy', $tarefa) }}" onsubmit="return confirm('Remover esta tarefa?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-small btn-danger">Remover</button>
            </form>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <p>Nenhuma tarefa cadastrada ainda</p>
    </div>
    @endforelse
</div>
@endsection