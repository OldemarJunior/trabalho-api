<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use App\Models\Author;
use App\Models\Book;

// TODO: Implementar suas rotas aqui

/*
 * 📋 Rotas esperadas após implementação:
 * 
 * Autores:
 * GET    /authors              - Listar autores (index)
 * POST   /authors              - Criar autor (store) 
 * GET    /authors/{id}         - Buscar autor (show)
 * PUT    /authors/{id}         - Atualizar autor (update)
 * DELETE /authors/{id}         - Excluir autor (destroy)
 * GET    /authors/{id}/books   - Livros do autor (books)
 * 
 * Livros:
 * GET    /books                - Listar livros (index)
 * POST   /books                - Criar livro (store)
 * GET    /books/{id}           - Buscar livro (show) 
 * PUT    /books/{id}           - Atualizar livro (update)
 * DELETE /books/{id}           - Excluir livro (destroy)
 */

route::get('/authors', function () {
    return Author::all();
});

route::post('authors', function (Request $request) {
    $data = $request->validate([
        'nome' => 'required|string|min:2|max:255',
        'bio' => 'nullable|string|max:1000',
    ]);

    $author = new Author();
    $author->nome = $data['nome'];
    $author->bio = $data['bio'];
    $author->save();

    return response()->json($author, 201);
});

route::get('/authors/{id}', function ($id) {
    return Author::findOrFail($id);
});

route::put('/authors/{id}', function (Request $request, $id) {
    $author = Author::findOrFail($id);

    $data = $request->validate([
        'nome' => 'sometimes|required|string|min:2|max:255',
        'bio' => 'nullable|string|max:1000',
    ]);

    if (array_key_exists('nome', $data))     $author->nome = $data['nome'];
    if (array_key_exists('bio', $data))      $author->nome = $data['bio'];

    $author->save();
    return response()->json($author);
});

route::delete('/authors/{id}', function ($id) {
    $author = Author::findOrFail($id);
    $author->delete();
    return response()->noContent();
});

Route::get('/authors/{id}/books', function ($id) {
    $author = Author::with('books')->findOrFail($id);
    return response()->json($author->books);
});



Route::get('/books', function () {
    return Book::all();
});


Route::post('/books', function (Request $request) {
    $data = $request->validate([
        'titulo' => [
            'required',
            'string',
            'min:2',
            'max:255',
            Rule::unique('books', 'titulo')->where(function ($query) use ($request) {
                return $query->where('autor_id', $request->autor_id);
            }),
        ],
        'autor_id' => 'required|integer|exists:authors,id',
        'ano_publicacao' => 'nullable|integer|min:1450|max:2024',
        'paginas' => 'nullable|integer|min:1',
        'genero' => 'nullable|string|max:100',
        'disponivel' => 'nullable|boolean',
    ]);

    $book = new Book();
    $book->titulo = $data['titulo'];
    $book->autor_id = $data['autor_id'];
    $book->ano_publicacao = $data['ano_publicacao'];
    $book->paginas = $data['paginas'];
    $book->genero = $data['genero'];
    $book->disponivel = $data['disponivel'];

    $book->save();

    return response()->json($book, 201);
});

route::get('/books/{id}', function ($id) {
    return Book::findOrFail($id);
});


Route::put('/books/{id}', function (Request $request, $id) {
    $book = Book::findOrFail($id);

    $data = $request->validate([
        'titulo' => 'sometimes|required|string|min:2|max:255',
        'autor_id' => 'sometimes|required|integer|exists:authors,id',
        'ano_publicacao' => 'nullable|integer|min:1450|max:' . date('Y'),
        'paginas' => 'nullable|integer|min:1',
        'genero' => 'nullable|string|max:100',
        'disponivel' => 'nullable|boolean',
    ]);

    $book->fill($data);
    $book->save();

    return response()->json($book);
});

Route::delete('/books/{id}', function ($id) {
    $book = Book::findOrFail($id);
    $book->delete();

    return response()->noContent();
});
