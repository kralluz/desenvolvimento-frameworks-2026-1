<div>
    <div class="form-group">
        <label>Nome</label>
        <input name="nome" value="{{ old('nome', $categoria->nome ?? '') }}" maxlength="20" required>
        @error('nome') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Cor (opcional)</label>
        <input type="color" name="cor" value="{{ old('cor', $categoria->cor ?? '#667eea') }}">
        @error('cor') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label>Descrição (opcional)</label>
        <textarea name="descricao" rows="4">{{ old('descricao', $categoria->descricao ?? '') }}</textarea>
        @error('descricao') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
