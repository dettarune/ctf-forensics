<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Hanya Method Index (Read Only)
    public function index(Request $request)
    {
        $search = $request->search;
        $students = Student::with('classroom')
            ->when($search, function($q, $search){
                $q->where('nama', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        // Mengarah ke view 'student.blade.php' (bukan admin.student.index)
        return view('student', [
            'title' => 'Data Siswa',
            'students' => $students
        ]);
    }
}