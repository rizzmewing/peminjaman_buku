<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                      // ID buku otomatis
            $table->string('title');           // Judul buku
            $table->string('author');          // Penulis buku
            $table->text('description')->nullable();  // Deskripsi (boleh kosong)
            $table->string('image')->nullable();       // Nama file gambar
            $table->timestamps();              // created_at & updated_at
            $table->date('borrowed_at')->nullable(); // tanggal pinjam
        $table->date('due_date')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
