<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index()
    {
        // Mengambil semua data mahasiswa dari database
        $matkul = Matkul::all();
        // Mengirim data ke view
        return view('matkul.index', compact('matkul'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'kode' => 'required|unique:matkuls',
            'nama'=> 'required',
            'jurusan'=> 'required'
        ]);
        
        Matkul::create($validated);

        return redirect('matkul');
    }

    public function edit($id)
    {
        $matkul = Matkul::findOrFail($id);
        return view('matkul.edit', compact('matkul'));
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'kode' => 'required|unique:matkuls,kode,' . $id, // Unique kecuali untuk data dengan ID ini
            'nama'=> 'required',
            'jurusan'=> 'required'
        ]);

        Matkul::findOrFail($id)->update($validated);

        return redirect('matkul');
    }

    public function delete($id)
    {
        // Cari data dan hapus
        Matkul::findOrFail($id)->delete();

        return redirect('matkul');
    }
}
