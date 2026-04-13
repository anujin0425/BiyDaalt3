@extends('layouts.app')

@section('content')
<div class="card shadow border-warning">
    <div class="card-header bg-warning"><h4>Ном засах</h4></div>
    <div class="card-body">
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label text-bold">Гарчиг</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Зохиолч</label>
                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Үнэ</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $book->price) }}" required>
            </div>
            <button type="submit" class="btn btn-warning text-dark">Шинэчлэх</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Буцах</a>
        </form>
    </div>
</div>
@endsection