@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center mb-4">Katalog Buku</h2>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol tambah buku --}}
    <div class="mb-4 text-center">
        <a href="{{ route('books.create') }}" class="btn btn-success">Tambah Buku</a>
    </div>

    {{-- Grid buku --}}
    <div class="row">
        @foreach ($books as $book)
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                {{-- Gambar buku --}}
                <img src="{{ asset('images/'.$book->image) }}" class="card-img-top" style="height: 220px; object-fit: cover;">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $book->title }}</h5>
                    <p class="card-text text-muted">{{ $book->author }}</p>

                    <p class="card-text text-muted small mb-2">
                        <strong>Pinjam:</strong> {{ $book->borrowed_at ?? '-' }} <br>
                        <strong>Pengembalian:</strong> {{ $book->due_date ?? '-' }}
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-primary btn-sm mb-1">Detail</a>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm mb-1">Hapus</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($books->isEmpty())
        <p class="text-center text-muted mt-4">Belum ada buku yang ditambahkan.</p>
    @endif

</div>

{{-- Tambahan style untuk kartu --}}
<style>
    body {
        background-color: #f8f9fa;
    }
    .card {
        border-radius: 0.5rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
</style>
@endsection
