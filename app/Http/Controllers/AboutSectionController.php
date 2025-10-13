<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutSection;

class AboutSectionController extends Controller
{
    public function show()
    {
        $deskripsi = AboutSection::where('type', 'deskripsi')->first();
        $visi = AboutSection::where('type', 'visi')->first();
        $misi = AboutSection::where('type', 'misi')->first();
        $kontak = AboutSection::where('type', 'kontak')->get()->keyBy('judul');

        $footer_desc = AboutSection::where('type', 'footer')->where('judul', 'footer_desc')->first();

        return view('admin.Tentang.index', compact('deskripsi', 'visi', 'misi', 'kontak', 'footer_desc'));
    }

    public function create(Request $request)
    {
        $type = $request->get('type'); // Ambil dari query string
        return view('admin.Tentang.create', compact('type'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'gambar_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $data = $request->only(['type', 'judul', 'isi']);

        // Simpan gambar 1 jika ada
        if ($request->hasFile('gambar_1')) {
            $data['gambar_1'] = $request->file('gambar_1')->store('images', 'public');
        }

        // Simpan gambar 2 jika ada
        if ($request->hasFile('gambar_2')) {
            $data['gambar_2'] = $request->file('gambar_2')->store('images', 'public');
        }

        AboutSection::create($data);

        return redirect()->route('about.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $section = AboutSection::findOrFail($id);
        return view('admin.Tentang.edit', compact('section'));
    }
    public function update(Request $request, $id)
    {
        $section = AboutSection::findOrFail($id);

        $request->validate([
            'type' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'gambar_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['type', 'judul', 'isi']);

        if ($request->hasFile('gambar_1')) {
            $data['gambar_1'] = $request->file('gambar_1')->store('images', 'public');
        }

        if ($request->hasFile('gambar_2')) {
            $data['gambar_2'] = $request->file('gambar_2')->store('images', 'public');
        }

        $section->update($data);

        return redirect()->route('about.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $section = AboutSection::findOrFail($id);
        $section->delete();
        return redirect()->route('about.index')->with('success', 'Section deleted successfully.');
    }
    public function editKontak()
    {
        $kontak = AboutSection::where('type', 'kontak')->get()->keyBy('judul');

        return view('admin.about.edit-kontak', compact('kontak'));
    }
    public function updateKontak(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        $fields = ['email', 'phone', 'location'];

        foreach ($fields as $field) {
            AboutSection::updateOrCreate(
                ['type' => 'kontak', 'judul' => $field],
                ['isi' => $request->$field]
            );
        }

        return redirect()->route('about.index')->with('success', 'Kontak berhasil diperbarui.');
    }

}
