@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Номын жагсаалт</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Шинэ ном нэмэх</a>
</div>

<table class="table table-bordered bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Гарчиг</th>
            <th>Зохиолч</th>
            <th>Үнэ</th>
            <th>Үйлдэл</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ number_format($book->price, 2) }} ₮</td>
            <td>
                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Засах</a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Устгах уу?')">Устгах</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection