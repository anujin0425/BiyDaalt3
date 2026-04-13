@extends('layouts.master') @section('title', 'Номын жагсаалт')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Бүх номын жагсаалт</h2>
   <a href="{{ route('books.create') }}" class="btn" style="background-color: #bdf0ff; color: #333; border: 1px solid #a3e8ff; font-weight: 500;">
    Шинэ ном нэмэх
</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Гарчиг</th>
            <th>Зохиолч</th>
            <th>Огноо</th>
            <th>Үнэ</th>
            <th>Төрөл</th>
            <th width="200px">Үйлдэл</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->published_date }}</td>
            <td>{{ number_format($book->price, 2) }}₮</td>
            <td>{{ $book->genre }}</td>
            <td>
                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Засах</a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Устгахдаа итгэлтэй байна уу?')">Устгах</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $books->links() }}
</div>
@endsection