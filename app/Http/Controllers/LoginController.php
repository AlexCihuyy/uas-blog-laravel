<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penulis;
use App\Models\Artikel;
use App\Models\KategoriArtikel;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function proses(Request $request)
    {
        $penulis = Penulis::where(
            'user_name',
            $request->username
        )->first();

        if ($penulis->password != $request->password) {
            return "Password salah";
        }

        $request->session()->put(
            'login',
            true
        );

        $request->session()->put(
            'nama',
            $penulis->nama_depan
        );

        return redirect('/dashboard');
    }

    public function dashboard(Request $request)
    {
        if (!$request->session()->get('login')) {
            return redirect('/login');
        }

        $jumlahArtikel = Artikel::count();
        $jumlahKategori = KategoriArtikel::count();
        $jumlahPenulis = Penulis::count();

        return view(
            'dashboard',
            compact(
                'jumlahArtikel',
                'jumlahKategori',
                'jumlahPenulis'
            )
        );
    }

    public function logout(
        Request $request
    )
    {
        $request->session()->flush();

        return redirect('/login');
    }
}