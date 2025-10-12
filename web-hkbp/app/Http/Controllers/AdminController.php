<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Menampilkan tampilan dashboard untuk admin
        return view('admin.dashboard');
    }
}
