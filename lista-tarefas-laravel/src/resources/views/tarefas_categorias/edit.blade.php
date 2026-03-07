@extends('layouts.app')
@section('title', 'Editar categoria')

@section('content')
<div class="form-container">
    <form method="POST" action="{{ route('tarefas_categorias.update', $tarefasCategoria) }}">
        @csrf
        @method('PUT')
        @include('tarefas_categorias._form', ['categoria' => $tarefasCategoria])
        <div class="actions">
            <button class="btn">Atualizar</button>
            <a href="{{ route('tarefas_categorias.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</div>
@endsection
