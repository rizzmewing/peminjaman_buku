@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2>Detail Buku</h2>

    <div class="card mt-3" style="max-width: 500px">
        <div class="card-body">

            <img src="{{ asset('images/'.$book->image) }}" 
                 class="img-fluid mb-3" 
                 style="max-height: 250px; object-fit: cover;">

            <h4>{{ $book->title }}</h4>
            <p><strong>Penulis:</strong> {{ $book->author }}</p>
            <p><strong>Deskripsi:</strong><br> {{ $book->description }}</p>

            <p>
                <strong>Tanggal Peminjaman:</strong> {{ $book->borrowed_at ?? '-' }} <br>
                <strong>Batas Pengembalian:</strong> {{ $book->due_date ?? '-' }}
            </p>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

</div>
@endsection
c