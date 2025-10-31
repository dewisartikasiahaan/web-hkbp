<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;      // <-- Import Model
use Illuminate\Http\Request;  // <-- Import Request

class PengumumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data, urutkan dari terbaru
        $pengumuman = Pengumuman::orderBy('tanggal_publikasi', 'desc')->get();
        
        // Kirim data ke view
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    /**
     * Show the form for creating a new resource.
     * (Kita tidak pakai ini karena kita pakai Modal)
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_publikasi' => 'required|date',
        ]);

        // Buat data baru
        Pengumuman::create($request->all());

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('pengumuman.index')
                         ->with('success', 'Pengumuman baru berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Kita tidak pakai ini)
     */
    public function show(Pengumuman $pengumuman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * (Kita tidak pakai ini karena kita pakai Modal)
     */
    public function edit(Pengumuman $pengumuman)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        // Validasi data
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_publikasi' => 'required|date',
        ]);

        // Update data
        $pengumuman->update($request->all());

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('pengumuman.index')
                         ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        
        return redirect()->route('pengumuman.index')
                         ->with('success', 'Pengumuman berhasil dihapus.');
    }
}