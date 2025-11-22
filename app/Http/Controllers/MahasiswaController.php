<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Halaman Form
    public function form()
    {
        return view('form');
    }

    // Menyimpan data ke session
    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required'
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim
        ]);

        return redirect('/tampil');
    }

    // Menampilkan data dari session
    public function tampil()
    {
        $nama = session('nama');
        $nim = session('nim');

        return view('tampil', compact('nama', 'nim'));
    }
}
