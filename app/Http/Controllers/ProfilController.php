<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{


    // Halaman Profil
    public function index()
{
    $data = [
        'title' => 'Profil', // 🔥 Tambahin ini
        'nama' => 'Dafi',
        'kelas' => '11 PPLG 2',
        'sekolah' => 'SMK Raden Umar Said Kudus'
    ];
    return view ('profil',['title' => "Profile"], $data);
}


    // Halaman Kontak
    public function kontak()
    {
        return view('kontak');
    }

    public function home()
    {
        return view('home');
    }
}
