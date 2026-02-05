<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // $books = [
        //     ['name' => 'Libro Nuovo', 'pages' => 100, 'year' => 2026],
        //     ['name' => 'Libro Medio', 'pages' => 1100, 'year' => 2024],
        //     ['name' => 'Libro Vecchio', 'pages' => 200, 'year' => 2022],
        // ];

        $books = Book::all();
        return view('welcome', ['books' => $books]);
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {

        Book::create([
            'name' => $request->name,
            'pages' => $request->input('pages'),
            'year' => $request->year,
        ]);

        return redirect()->route('books.index');
    }
}
