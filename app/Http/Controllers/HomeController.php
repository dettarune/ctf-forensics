<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Kita kirim variabel 'title' ke view
        return view('admin.dashboard', ['title' => 'Dashboard Utama']);
    }
}