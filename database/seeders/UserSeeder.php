<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Akun ADMIN
        User::create([
            'name' => 'Admin Kepegawaian',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'nidn' => '-',
            'jabatan_saat_ini' => 'Staf Kepegawaian'
        ]);

        // 2. Buat Akun DOSEN (Contoh 1)
        User::create([
            'name' => 'Dr. Budi Santoso, M.Kom',
            'email' => 'dosen@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nidn' => '0411058801',
            'jabatan_saat_ini' => 'Asisten Ahli'
        ]);

        // 3. Buat Akun DOSEN (Contoh 2)
        User::create([
            'name' => 'Siti Aminah, S.T., M.T.',
            'email' => 'siti@kampus.ac.id',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nidn' => '0412069002',
            'jabatan_saat_ini' => 'Tenaga Pengajar'
        ]);
    }
}
