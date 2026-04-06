<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $guardians = Guardian::when($search, function($q) use ($search){
            $q->where('name', 'like', "%$search%");
        })->latest()->paginate(10);
        
        return view('admin.guardian.index', compact('guardians'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'phone' => 'nullable', 'job' => 'nullable']);
        Guardian::create($data);
        return response()->json(['status' => 'success']);
    }
}