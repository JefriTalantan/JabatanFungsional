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
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengajuan (Dokumen ini milik pengajuan ID berapa?)
            $table->foreignId('pengajuan_id')->constrained()->onDelete('cascade');

            // Kategori Tri Dharma
            $table->enum('kategori', ['pendidikan', 'penelitian', 'pengabdian', 'penunjang']);

            $table->string('nama_dokumen'); // Misal: SK Mengajar Ganjil 2024
            $table->text('deskripsi')->nullable();
            $table->string('file_path'); // Lokasi file tersimpan di folder

            // Nilai KUM (diisi oleh penilai/admin)
            $table->float('nilai_kum')->nullable()->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
