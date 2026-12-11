<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        return view('session_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim,
        ]);

        return redirect('/session/tampil');
    }

    public function show()
    {
        $nama = session('nama');
        $nim = session('nim');

        return view('session_tampil', compact('nama', 'nim'));
    }
}
