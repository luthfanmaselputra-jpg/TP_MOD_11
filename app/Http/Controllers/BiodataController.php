<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        return view('biodata.form');
    }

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

        return redirect('/hasil');
    }

    public function hasil()
    {
        return view('biodata.hasil', [
            'nama' => session('nama'),
            'nim' => session('nim')
        ]);
    }
}
