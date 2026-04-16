@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Livros Cadastrados</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Novo Livro</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Ano</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year }}</td>
            <td>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Deseja excluir este livro?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Excluir</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">Nenhum livro cadastrado.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection