<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PendetaController extends Controller
{
    public function index()
    {
        // Menampilkan tampilan dashboard untuk pendeta
        return view('pendeta.dashboard');
    }
}
