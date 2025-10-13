<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kontak;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalKontak = Kontak::count();

        // Statistik Berita
        $labels = [];
        $data = [];
        foreach (range(1, 12) as $month) {
            $labels[] = Carbon::create()->month($month)->format('F');
            $data[] = Berita::whereMonth('created_at', $month)->count();
        }

        // Statistik Kontak
        $labelsKontak = [];
        $dataKontak = [];
        foreach (range(1, 12) as $month) {
            $labelsKontak[] = Carbon::create()->month($month)->format('F');
            $dataKontak[] = Kontak::whereMonth('created_at', $month)->count();
        }

        return view('admin.dashbord', compact(
            'totalBerita',
            'totalGaleri',
            'totalKontak',
            'labels',
            'data',
            'labelsKontak',
            'dataKontak'
        ));
    }
    public function edit()
    {
        return view('admin.profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'photo' => 'nullable|image|max:5024', 
        ]);

        if ($request->hasFile('photo')) {
            $filename = time() . '.' . $request->photo->extension();
            $request->photo->storeAs('public/profile', $filename);
            $user->photo = 'profile/' . $filename;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('password_error', 'Password sekarang salah.');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('password_success', 'Password berhasil diperbarui.');
    }


}
