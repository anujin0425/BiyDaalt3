<?php

namespace App\Http\Controllers;

use App\Models\Book; 
use App\Http\Requests\StoreBookRequest; 
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all(); 
        return view('Books.index', compact('books'));
    }

    public function create()
    {
        return view('Books.create');
    }

    public function store(StoreBookRequest $request) 
    {
        Book::create($request->validated());
        return redirect()->route('books.index')->with('success', 'Ном амжилттай нэмэгдлээ!');
    }

    public function show(Book $book)
    {
        return view('Books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('Books.edit', compact('book'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $book->update($request->validated());
        return redirect()->route('books.index')->with('success', 'Номын мэдээлэл амжилттай шинэчлэгдлээ!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Ном устгагдлаа.');
    }

    public function preview(Request $request) 
    {
        session()->reflash();
        return view('Books.preview');
    }

    public function keepSpecific(Request $request) 
    {
        session()->keep(['success', 'status']);
        return redirect()->route('books.index');
    }
}