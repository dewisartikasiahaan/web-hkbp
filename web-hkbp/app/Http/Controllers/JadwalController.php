<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    // Tampilkan semua jadwal
    public function index()
    {
        $jadwals = Jadwal::orderBy('tanggal', 'desc')->get();
        return view('admin.jadwal_ibadah', compact('jadwals'));
    }

    // Form tambah jadwal
    public function create()
    {
        return view('admin.jadwal_create');
    }

    // Simpan jadwal baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'nullable|date_format:H:i',
            'tempat' => 'required|string|max:255',
            'pengkhotbah' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal ibadah berhasil ditambahkan!');
    }

    // Form edit jadwal
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        return view('admin.jadwal_edit', compact('jadwal'));
    }

    // Update jadwal
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'nullable|date_format:H:i',
            'tempat' => 'required|string|max:255',
            'pengkhotbah' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal ibadah berhasil diperbarui!');
    }

    // Hapus jadwal
    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal ibadah berhasil dihapus!');
    }

    // Tampilkan jadwal untuk jemaat
    public function showForJemaat()
    {
        $jadwals = Jadwal::orderBy('tanggal', 'asc')->get();
        return view('jemaat.jadwal', compact('jadwals'));
    }
}