@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Categorias</h1>
        <p style="color: #999; font-size: 0.95rem;">Gerenciar todas as categorias do sistema</p>
    </div>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary">+ Nova Categoria</a>
</div>

@if($categorias->count() > 0)
<table class="table table-hover">
    <thead>
        <tr>
            <th style="width: 60px;">ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th style="width: 200px; text-align: center;">Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categorias as $categoria)
        <tr>
            <td><strong>#{{ $categoria->id }}</strong></td>
            <td>{{ $categoria->nome }}</td>
            <td style="color: #666;">{{ Str::limit($categoria->descricao, 50) ?? 'Sem descrição' }}</td>
            <td style="text-align: center;">
                <div class="btn-group" role="group">
                    <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-sm btn-warning" title="Editar categoria {{ $categoria->nome }}" aria-label="Editar">Editar</a>
                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Tem certeza?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<div style="text-align: center; padding: 3rem 0; color: #999;">
    <p style="font-size: 1.1rem; margin-bottom: 1rem;">Nenhuma categoria cadastrada</p>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary">Criar a primeira categoria</a>
</div>
@endif
@endsection
