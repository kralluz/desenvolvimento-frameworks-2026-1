@php
$statusOptions = ['pendente' => 'Pendente', 'fazendo' => 'Fazendo', 'finalizada' => 'Finalizada'];
@endphp

<div>
    <div class="form-group">
        <label>Título</label>
        <input name="titulo" value="{{ old('titulo', $tarefa->titulo ?? '') }}" required>
        @error('titulo') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Descrição</label>
        <textarea name="descricao" rows="4">{{ old('descricao', $tarefa->descricao ?? '') }}</textarea>
        @error('descricao') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status" required>
            @foreach($statusOptions as $valor => $label)
            <option value="{{ $valor }}"
                @selected(old('status', $tarefa->status ?? 'pendente') === $valor)>
                {{ $label }}
            </option>
            @endforeach
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Categoria</label>
        <select name="tarefa_categoria_id">
            <option value="">Sem categoria</option>
            @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                @selected(old('tarefa_categoria_id', $tarefa->tarefa_categoria_id ?? null) == $categoria->id)>
                {{ $categoria->nome }}
            </option>
            @endforeach
        </select>
        @error('tarefa_categoria_id') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>