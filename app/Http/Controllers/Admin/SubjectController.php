<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        
        // Search Mapel ATAU Nama Guru
        $subjects = Subject::with('teacher')
            ->when($search, function($query, $search){
                $query->where('name', 'like', "%{$search}%")
                      ->orWhereHas('teacher', function($q) use ($search){
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10);
            
        $subjects->appends(['search' => $search]);
            
        $teachers = Teacher::all();
        return view('admin.subject.index', compact('subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'teacher_id' => 'nullable|exists:teachers,id'
        ]);

        Subject::create($request->all());
        return response()->json(['status' => 'success']);
    }
}