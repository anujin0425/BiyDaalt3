<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = \App\Models\Book::paginate(5);
    return view('books.index', compact('books'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \App\Models\Book::create($request->all());
        return redirect()->route('books.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       
    $book = \App\Models\Book::findOrFail($id);
    return view('books.show', compact('book'));
}
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $book = \App\Models\Book::findOrFail($id);
    return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
    $book = \App\Models\Book::findOrFail($id);
    $book->update($request->all());

    // Жагсаалт руу буцна
    return redirect()->route('books.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = \App\Models\Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index');
    }
}
