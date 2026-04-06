<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::latest()->paginate(10);
        return view('admin.classroom.index', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        Classroom::create(['name' => $request->name]);
        return response()->json(['message' => 'Success']);
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete();
        return back();
    }
}