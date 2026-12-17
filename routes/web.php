<?php

use Illuminate\Support\Facades\Route;

$books = [
    [
        'id' => 1,
        'title' => 'O Grande Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'published_year' => 1925,
        'genre' => 'Ficção',
        'description' => 'Romance ambientado nos anos 1920 sobre Jay Gatsby, um milionário misterioso que dá festas extravagantes na esperança de reencontrar Daisy Buchanan.',
    ],
    [
        'id' => 2,
        'title' => 'O Sol é para Todos',
        'author' => 'Harper Lee',
        'published_year' => 1960,
        'genre' => 'Ficção',
        'description' => 'Numa pequena cidade do Alabama nos anos 1930, a menina Scout Finch cresce em meio ao racismo e à desigualdade social.',
    ],
    [
        'id' => 3,
        'title' => '1984',
        'author' => 'George Orwell',
        'published_year' => 1949,
        'genre' => 'Ficção',
        'description' => 'Romance distópico sobre um futuro opressivo em que o governo controla a vida, o pensamento e a linguagem.',
    ],
];

Route::get('/', function () use ($books) {
    return view('welcome', ['books' => $books]);
})->name('index');

Route::get('/livros', function () use ($books) {
    return view('books.index', ['books' => $books]);
})->name('books.index');

Route::get('/livros/{id}', function (int $id) use ($books) {
    $book = array_find($books, fn ($book) => $book['id'] === $id);

    abort_if($book === null, 404);

    return view('books.show', ['book' => $book]);
})->whereNumber('id')->name('books.show');