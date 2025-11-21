@extends('layout')

@section('content')
<div class="mb-4">
    <h1>Criar Nova Categoria</h1>
    <p style="color: #999; font-size: 0.95rem;">Preencha os dados abaixo para criar uma nova categoria</p>
</div>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf
    <div class="mb-4">
        <label for="nome" class="form-label">Nome da Categoria <span style="color: #ef4444;">*</span></label>
        <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: Eletrônicos" required autofocus>
    </div>
    <div class="mb-4">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea class="form-control" id="descricao" name="descricao" placeholder="Adicione uma descrição (opcional)" rows="5"></textarea>
    </div>
    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-success">✓ Salvar Categoria</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
@endsection
