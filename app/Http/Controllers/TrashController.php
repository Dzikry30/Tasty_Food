<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kontak;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    public function index()
    {
        $beritas = Berita::onlyTrashed()->get();
        $galeris = Galeri::onlyTrashed()->get();
        $pesans = Kontak::onlyTrashed()->get();

        return view('admin.trash', compact('beritas', 'galeris', 'pesans'));
    }

    public function restore($type, $id)
    {
        $model = $this->getModel($type)::onlyTrashed()->findOrFail($id);
        $model->restore();

        return back()->with('success', ucfirst($type).' berhasil direstore!');
    }

    public function forceDelete($type, $id)
    {
        $modelClass = $this->getModel($type);
        $model = $modelClass::onlyTrashed()->findOrFail($id);

        // Hapus file gambar kalau tipenya galeri
        if ($type === 'galeri' && $model->gambar && Storage::exists('public/' . $model->gambar)) {
            Storage::delete('public/' . $model->gambar);
        }

        $model->forceDelete();

        return back()->with('success', ucfirst($type) . ' berhasil dihapus permanen!');
    }


    private function getModel($type)
    {
        return match($type) {
            'berita' => Berita::class,
            'galeri' => Galeri::class,
            'pesan'  => Kontak::class,
            default => abort(404),
        };
    }
}
