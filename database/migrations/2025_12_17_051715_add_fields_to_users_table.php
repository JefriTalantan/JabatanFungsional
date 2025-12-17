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
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom baru
            $table->string('nidn')->nullable()->after('email'); // Nomor Induk Dosen
            $table->string('jabatan_saat_ini')->default('Tenaga Pengajar')->after('nidn');
            $table->enum('role', ['dosen', 'admin'])->default('dosen')->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
