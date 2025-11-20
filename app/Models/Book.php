<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Nama tabel (opsional, kalau nama tabel sesuai plural model otomatis tidak perlu)
    protected $table = 'books';

protected $fillable = [
    'title',
    'author',
    'description',
    'image',
    'borrowed_at',
    'due_date',
];


}
