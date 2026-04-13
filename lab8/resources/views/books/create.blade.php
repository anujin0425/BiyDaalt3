@extends('layouts.master')

@section('title', 'Шинэ ном нэмэх')

@section('content')
<div class="card shadow-sm">
    <div class="card-header text-dark" style="background-color: #ffc0cb;">
        <h4 class="mb-0">Шинэ ном бүртгэх</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Номын гарчиг</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Зохиолч</label>
                <input type="text" name="author" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Хэвлэгдсэн огноо</label>
                <input type="text" name="published_date" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Үнэ</label>
                <input type="text" name="price" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Төрөл</label>
                <select name="genre" class="form-control" required>
                    <option value="Уран зохиол">Уран зохиол</option>
                    <option value="Технологи">Технологи</option>
                    <option value="Түүх">Түүх</option>
                </select>
            </div>
            <button type="submit" class="btn" style="background-color: #ffc0cb;">Хадгалах</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Буцах</a>
        </form>
    </div>
</div>
@endsection