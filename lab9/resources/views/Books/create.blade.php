@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4>Шинэ ном нэмэх</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Гарчиг</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Зохиолч</label>
                <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Үнэ</label>
                <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success">Хадгалах</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Буцах</a>
            </div>

        </form> </div>
</div>
@endsection