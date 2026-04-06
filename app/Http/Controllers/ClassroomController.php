<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $classrooms = Classroom::when($search, function($q, $search){
                $q->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('classroom', [
            'title' => 'Data Kelas',
            'classrooms' => $classrooms
        ]);
    }
}