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
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel user (siapa yang mengajukan)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data Pengajuan
            $table->string('jabatan_tujuan'); // Misal: Lektor
            $table->date('tanggal_pengajuan');

            // Status: draft (masih edit), submitted (diajukan), approved (selesai), rejected (tolak)
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');

            // Catatan dari admin jika ada revisi
            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
