@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Buku</h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="title" class="form-control"
                value="{{ old('title', $book->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Penulis</label>
            <input type="text" name="author" class="form-control"
                value="{{ old('author', $book->author) }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="5">{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Gambar Buku (Opsional)</label>
            <input type="file" name="image" class="form-control">

            @if ($book->image)
            <p class="mt-2">Gambar saat ini:</p>
            <img src="{{ asset('storage/' . $book->image) }}" width="120">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Buku</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
