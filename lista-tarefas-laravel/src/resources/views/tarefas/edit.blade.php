@extends('layouts.app')
@section('title', 'Editar tarefa')

@section('content')
<div class="form-container">
    <form method="POST" action="{{ route('tarefas.update', $tarefa) }}">
        @csrf
        @method('PUT')
        @include('tarefas._form', ['tarefa' => $tarefa])
        <div class="actions">
            <button class="btn">Atualizar</button>
            <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</div>
@endsection