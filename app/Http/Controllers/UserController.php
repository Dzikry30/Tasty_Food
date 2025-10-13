<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use Illuminate\Http\Request;
use App\Models\Kontak;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifikasiEmail;
use App\Models\Berita;
use App\Models\Galeri;

class UserController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->take(3)->get();
        $galeris = Galeri::latest()->take(6)->get();

        return view('user.index', compact('beritas', 'galeris'));
    }
    public function show()
    {
        $deskripsi = AboutSection::where('type', 'deskripsi')->first();
        $visi = AboutSection::where('type', 'visi')->first();
        $misi = AboutSection::where('type', 'misi')->first();

        return view('user.TentangKami', compact('deskripsi', 'visi', 'misi'));
    }
    public function news(Request $request)
    {
        $limit = $request->input('limit', 4);

        $beritaUtama = Berita::latest()->first(); // ambil 1 berita terbaru
        $beritas = Berita::latest()
                    ->where('id', '!=', optional($beritaUtama)->id) // selain yang utama
                    ->take($limit)
                    ->get();

        if ($request->ajax()) {
            return view('user.berita-item', compact('beritas'))->render();
        }

        return view('user.berita', compact('beritas', 'beritaUtama', 'limit'));
    }
    public function showBerita($id)
    {
        $berita = Berita::findOrFail($id);
        return view('user.detail-berita', compact('berita'));
    }


    public function gallery(Request $request)
    {
        $carouselGaleri = Galeri::latest()->take(3)->get();

        // Untuk grid galeri utama (8 awal atau lebih jika load more)
        $limit = $request->input('limit', 8); // default 8
        $galeris = Galeri::latest()->skip(3)->take($limit)->get(); // skip 3 pertama

        if ($request->ajax()) {
            return view('user.galeri-items', compact('galeris'))->render();
        }

        return view('user.Gallery', compact('carouselGaleri', 'galeris'));
    }


    public function contact()
    {
        $kontak = AboutSection::where('type', 'kontak')->get()->keyBy('judul');

        return view('user.KontakKami', compact('kontak'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Simpan ke DB
        Kontak::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        // Ambil email tujuan dari database
        $emailTujuan = AboutSection::where('type', 'kontak')->where('judul', 'email')->value('isi');

        // Default fallback kalau gak ketemu email di database
        if (!$emailTujuan) {
            $emailTujuan = 'fahmidzikry@gmail.com'; // atau bisa kasih notifikasi error
        }

        // Kirim Email
        $data = [
            'nama' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'pesan' => $request->message,
        ];

        Mail::to($emailTujuan)->send(new NotifikasiEmail($data));

        return redirect()->route('kontak-kami')->with('success', 'Pesan berhasil dikirim.');
    }
}
