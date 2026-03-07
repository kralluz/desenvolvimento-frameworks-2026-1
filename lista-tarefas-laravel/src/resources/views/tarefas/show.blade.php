@extends('layouts.app')
@section('title', 'Detalhes da Tarefa')

@section('content')
<div class="card">
    <div class="info-row"><span>Título:</span> {{ $tarefa->titulo }}</div>
    <div class="info-row"><span>Descrição:</span> {{ $tarefa->descricao }}</div>
    <div class="info-row">
        <span>Status:</span> 
        <span class="badge status-{{ $tarefa->status }}">{{ ucfirst($tarefa->status) }}</span>
    </div>
    <div class="info-row">
        <span>Categoria:</span> 
        @if($tarefa->categoria)
            <span class="badge" style="background-color: {{ $tarefa->categoria->cor ?? '#6c757d' }}; color: white;">
                {{ $tarefa->categoria->nome }}
            </span>
            @if($tarefa->categoria->descricao)
                <br><small style="color: #666; margin-left: 10px;">{{ $tarefa->categoria->descricao }}</small>
            @endif
        @else
            <span style="color: #999;">Sem categoria</span>
        @endif
    </div>
</div>

<div class="actions">
    <a href="{{ route('tarefas.edit', $tarefa) }}" class="btn">Editar</a>
    <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>
</div>
@endsection