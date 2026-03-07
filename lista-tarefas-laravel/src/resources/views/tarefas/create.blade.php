@extends('layouts.app')
@section('title', 'Nova tarefa')

@section('content')
<div class="form-container">
    <form method="POST" action="{{ route('tarefas.store') }}">
        @csrf
        @include('tarefas._form')
        <div class="actions">
            <button class="btn">Salvar</button>
            <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</div>
@endsection