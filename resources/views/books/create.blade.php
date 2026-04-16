@extends('layouts.app')

@section('content')
<h2>Cadastrar Livro</h2>

<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title') }}">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
               value="{{ old('author') }}">
        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Ano</label>
        <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
               value="{{ old('year') }}">
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Voltar</a>
    <button type="submit" class="btn btn-success">Salvar</button>
</form>
@endsection