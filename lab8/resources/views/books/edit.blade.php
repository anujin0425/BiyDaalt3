@extends('layouts.master')

@section('content')
<div class="card shadow-sm">
    <div class="card-header text-dark" style="background-color: #ffc0cb;">
        <h4 class="mb-0">Ном засварлах</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label class="form-label">Номын гарчиг</label>
                <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Зохиолч</label>
                <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Хэвлэгдсэн огноо</label>
                <input type="text" name="published_date" class="form-control" value="{{ $book->published_date }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Үнэ</label>
                <input type="text" name="price" class="form-control" value="{{ $book->price }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Төрөл</label>
                <input type="text" name="genre" class="form-control" value="{{ $book->genre }}" required>
            </div>

            <button type="submit" class="btn" style="background-color: #ffc0cb;">Шинэчлэх</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Буцах</a>
        </form>
    </div>
</div>
@endsection