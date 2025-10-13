<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        $kontaks = Kontak::latest()->get();
        return view('admin.kontak.index', compact('kontaks'));
    }
    public function destroy($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete(); // soft delete
        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }

}
