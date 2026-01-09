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
        Schema::create('financial_records', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');                         // Tanggal transaksi
            $table->enum('kategori', ['income', 'expense']); // Masuk atau Keluar
            $table->decimal('jumlah', 15, 2);                // 15 digit total, 2 digit koma (Aman buat Triliunan)
            $table->text('deskripsi');
            $table->foreignId('created_by')->constrained('users'); // Relasi ke tabel users
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_records');
    }
};
