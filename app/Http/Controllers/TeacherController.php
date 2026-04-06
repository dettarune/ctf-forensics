<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $teachers = Teacher::with('subject')
            ->when($search, function($q, $search){
                $q->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('teacher', [
            'title' => 'Data Guru',
            'teachers' => $teachers
        ]);
    }
}