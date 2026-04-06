<?php

namespace App\Http\Controllers\Admin; // <--- Pastikan Namespace ini 'Admin' (A Besar)

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Menampilkan daftar guru dengan pagination dan search.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        // Kita load relasi 'subject' (mapel) agar bisa menampilkan guru ini mengajar apa
        // Asumsi: Di model Teacher sudah ada fungsi public function subject() { return $this->hasOne(Subject::class); }
        $teachers = Teacher::with('subject')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10); // Pagination 10 data per halaman

        // Agar parameter search tidak hilang saat klik halaman 2, 3, dst
        $teachers->appends(['search' => $search]);

        return view('admin.teacher.index', compact('teachers'));
    }

    /**
     * Menyimpan data guru baru (via AJAX).
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        // Simpan ke database
        // Note: Kita tidak menyimpan 'subject' di sini karena strukturnya: 
        // Mapel yang memilih Gurunya (tabel subjects punya kolom teacher_id).
        Teacher::create($validated);

        // Return JSON sukses
        return response()->json([
            'message' => 'Data guru berhasil disimpan',
            'status'  => 'success'
        ], 200);
    }

    /**
     * Menghapus data guru.
     */
    public function destroy(Teacher $teacher)
    {
        try {
            $teacher->delete();
            return back()->with('success', 'Data guru berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data guru.');
        }
    }
}