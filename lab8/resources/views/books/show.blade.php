@extends('layouts.master')

@section('title', 'Номын дэлгэрэнгүй')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header" style="background-color: #ffc0cb;">
            <h4 class="mb-0">{{ $book->title }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Зохиолч:</strong> {{ $book->author }}</p>
            <p><strong>Төрөл:</strong> {{ $book->genre }}</p>
            <p><strong>Үнэ:</strong> {{ number_format($book->price) }} ₮</p>
            <p><strong>Хэвлэгдсэн огноо:</strong> {{ $book->published_date }}</p>
            
            <hr>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Буцах</a>
        </div>
    </div>
</div>
@endsection