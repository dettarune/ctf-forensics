<?php

namespace App\Http\Controllers\Admin; // <--- Perhatikan Huruf A Besar

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $students = Student::with('classroom')
            ->when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10); 
        
        $classrooms = Classroom::all();
        return view('admin.student.index', compact('students', 'classrooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:students,email',
            'classroom_id' => 'required|exists:classrooms,id',
            'gender' => 'nullable',
            'address' => 'nullable'
        ]);

        Student::create($validated);
        return response()->json(['message' => 'Success']);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('success', 'Deleted');
    }
}