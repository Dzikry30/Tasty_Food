<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Berita;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->get();
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        // Menampilkan form tambah berita
        return view('admin.berita.create');
    }

   public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|max:5120',
        ]);

        $berita = new Berita();
        $berita->judul = $request->judul;
        $berita->isi = $request->isi;

        if ($request->hasFile('gambar')) {
            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->storeAs('public/berita', $filename);
            $berita->gambar = 'berita/' . $filename;
        }

        if ($berita->save()) {
            return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan berita.');
        }
    }
    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.show', compact('berita'));
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|max:5120',
        ]);

        $berita = Berita::findOrFail($id);
        $berita->judul = $request->judul;
        $berita->isi = $request->isi;

        // Kalau ada file gambar baru
        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::exists('public/' . $berita->gambar)) {
                Storage::delete('public/' . $berita->gambar);
            }

            $filename = time() . '.' . $request->gambar->extension();
            $request->gambar->storeAs('public/berita', $filename); // ✅ disimpan ke storage/app/public/berita
            $berita->gambar = 'berita/' . $filename;

        }


        if ($berita->save()) {
            return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui.')->with('gambar', $berita->gambar);
        } else {
            return back()->with('error', 'Gagal memperbarui berita.');
        }
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete(); 

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dipindahkan ke sampah.');
    }

}
