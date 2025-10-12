<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JemaatController extends Controller
{
    public function index()
    {
        // Menampilkan tampilan dashboard untuk jemaat
        return view('jemaat.dashboard');
    }
}
