@extends('layouts.app')
@section('title', 'Nova categoria')

@section('content')
<div class="form-container">
    <form method="POST" action="{{ route('tarefas_categorias.store') }}">
        @csrf
        @include('tarefas_categorias._form')
        <div class="actions">
            <button class="btn">Salvar</button>
            <a href="{{ route('tarefas_categorias.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</div>
@endsection
