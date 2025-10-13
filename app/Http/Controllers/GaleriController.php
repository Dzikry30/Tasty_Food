<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $filename = time() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->storeAs('public/galeri', $filename);

            Galeri::create([
                'gambar' => 'galeri/' . $filename,
            ]);
        }

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil ditambahkan.');
    }
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        // Jangan hapus file dulu
        $galeri->delete();

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil dihapus (soft delete).');
    }


}
