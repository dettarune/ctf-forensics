<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KontakController;

// ==========================================================
// 1. IMPORT CONTROLLER DENGAN ALIAS (Supaya tidak bentrok)
// ==========================================================

// Controller ADMIN (Namespace: App\Http\Controllers\Admin)
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\GuardianController as AdminGuardianController;
use App\Http\Controllers\Admin\ClassroomController as AdminClassroomController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;

// Controller PUBLIK (Namespace: App\Http\Controllers)
use App\Http\Controllers\StudentController as PublicStudentController;
use App\Http\Controllers\TeacherController as PublicTeacherController;
use App\Http\Controllers\ClassroomController as PublicClassroomController;

// ==========================================================
// 2. ROUTE UTAMA (HALAMAN DEPAN / PUBLIK)
// ==========================================================

// Ini yang bikin tampilan awal jadi WEB USER (Putih), bukan Login.
Route::get('/', function () {
    return view('home', ['title' => 'Beranda']); 
})->name('landing');

// Route Menu Publik (Bisa Diakses Tanpa Login)
Route::get('/siswa', [PublicStudentController::class, 'index'])->name('public.student');
Route::get('/guru', [PublicTeacherController::class, 'index'])->name('public.teacher');
Route::get('/kelas', [PublicClassroomController::class, 'index'])->name('public.classroom');

// ==========================================================
// 3. ROUTE LOGIN & LOGOUT
// ==========================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==========================================================
// 4. ROUTE ADMIN (WAJIB LOGIN)
// ==========================================================
Route::middleware(['auth'])->group(function () {
    
    // DASHBOARD ADMIN (URL: /dashboard)
    // Pastikan HomeController mengarah ke view admin dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])->name('home.index');
    
    // Halaman Profil & Kontak (Admin Context)
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

    // GROUP CRUD ADMIN (URL: /admin/...)
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Student Management
        Route::get('/student', [AdminStudentController::class, 'index'])->name('student.index');
        Route::post('/student', [AdminStudentController::class, 'store'])->name('student.store');
        Route::delete('/student/{student}', [AdminStudentController::class, 'destroy'])->name('student.destroy');

        // Teacher Management
        Route::get('/teacher', [AdminTeacherController::class, 'index'])->name('teacher.index');
        Route::post('/teacher', [AdminTeacherController::class, 'store'])->name('teacher.store');

        // Classroom Management
        Route::get('/classrooms', [AdminClassroomController::class, 'index'])->name('classrooms.index');
        Route::post('/classrooms', [AdminClassroomController::class, 'store'])->name('classrooms.store');
        Route::delete('/classrooms/{classroom}', [AdminClassroomController::class, 'destroy'])->name('classrooms.destroy');

        // Subject Management
        Route::get('/subject', [AdminSubjectController::class, 'index'])->name('subject.index');
        Route::post('/subject', [AdminSubjectController::class, 'store'])->name('subject.store');

        // Guardian Management
        Route::get('/guardian', [AdminGuardianController::class, 'index'])->name('guardian.index');
        Route::post('/guardian', [AdminGuardianController::class, 'store'])->name('guardian.store');
    });
});