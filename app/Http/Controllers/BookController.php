<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Listar todos os livros
    public function index()
    {
        $books = Book::orderBy('title')->get();
        return view('books.index', compact('books'));
    }

    // Exibir formulário de criação
    public function create()
    {
        return view('books.create');
    }

    // Salvar novo livro
    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year'   => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        Book::create($request->only('title', 'author', 'year'));

        return redirect()->route('books.index')
                         ->with('success', 'Livro cadastrado com sucesso!');
    }

    // Exibir formulário de edição
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Atualizar livro
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year'   => 'required|integer|min:1000|max:' . date('Y'),
        ]);

        $book->update($request->only('title', 'author', 'year'));

        return redirect()->route('books.index')
                         ->with('success', 'Livro atualizado com sucesso!');
    }

    // Excluir livro
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
                         ->with('success', 'Livro excluído com sucesso!');
    }
}