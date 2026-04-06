<?php

namespace Database\Seeders;

// PENTING: Import semua Model
use App\Models\User;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Guardian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. ADMIN (Wajib Ada)
        // ==========================================
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'),
        ]);

        // ==========================================
        // 2. TEACHER (Buat 50 Data Guru)
        // ==========================================
        // Kita buat guru dulu supaya Subject bisa ngambil ID guru
        Teacher::factory(50)->create();

        // Tambah 1 Guru manual (biar pasti ada Pak Budi)
        Teacher::create([
            'name' => 'Pak Budi',
            'email' => 'budi@guru.com',
            'phone' => '08123456789',
            'address' => 'Jl. Pendidikan No. 1'
        ]);

        // ==========================================
        // 3. CLASSROOM (Buat 50 Data Kelas)
        // ==========================================
        // Buat kelas manual dulu (PPLG) biar rapi
        Classroom::insert([
            ['name' => 'X PPLG 1'],
            ['name' => 'X PPLG 2'],
            ['name' => 'XI PPLG 1'],
            ['name' => 'XII PPLG 1'],
        ]);
        
        // Sisanya (46 kelas) pakai factory random
        Classroom::factory(46)->create();

        // ==========================================
        // 4. SUBJECT (Buat 50 Data Mapel)
        // ==========================================
        Subject::factory(50)->create();

        // ==========================================
        // 5. GUARDIAN (Buat 50 Data Wali)
        // ==========================================
        Guardian::factory(50)->create();

        // ==========================================
        // 6. STUDENT (Buat 120 Data Siswa)
        // ==========================================
        // Supaya pagination 40/page kelihatan (dapat 3 halaman)
        Student::factory(120)->create();
    }
}