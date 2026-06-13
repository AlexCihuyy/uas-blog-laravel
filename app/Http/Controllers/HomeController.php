<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;
use App\Models\Penulis;

class HomeController extends Controller
{
    public function index()
    {
        $artikel = Artikel::with(
            'penulis',
            'kategori'
        )
        ->latest('id')
        ->get();

        $kategori = KategoriArtikel::all();

        return view(
            'home',
            compact(
                'artikel',
                'kategori'
            )
        );
    }

    public function detail($id)
    {
        $artikel = Artikel::with(
            'penulis',
            'kategori'
        )->findOrFail($id);

        $kategori = KategoriArtikel::all();

        $terkait = Artikel::where(
            'id_kategori',
            $artikel->id_kategori
        )
        ->where('id', '!=', $artikel->id)
        ->take(5)
        ->get();

        return view(
            'detail',
            compact(
                'artikel',
                'kategori',
                'terkait'
            )
        );
    }

    public function kategori($id)
    {
        if ($id == 'semua') {

            $kategori = new \stdClass();

            $kategori->nama_kategori =
                'Semua Artikel';

            $kategori->artikel = Artikel::with(
                'penulis',
                'kategori'
            )->get();

            return view(
                'kategori',
                compact('kategori')
            );
        }

        $kategori = KategoriArtikel::with('artikel')
            ->findOrFail($id);

        return view(
            'kategori',
            compact('kategori')
        );
    }

    public function adminArtikel()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $artikel = Artikel::with(
            'penulis',
            'kategori'
        )->get();

        return view(
            'admin.artikel',
            compact('artikel')
        );
    }

    public function tambahArtikel()
    {
        $kategori = KategoriArtikel::all();

        return view(
            'admin.tambah_artikel',
            compact('kategori')
        );
    }

    public function simpanArtikel(Request $request)
    {
        $namaGambar = '';

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $namaGambar =
                time() . '_' .
                $file->getClientOriginalName();

            $file->move(
                public_path('upload/artikel'),
                $namaGambar
            );
        }

        Artikel::create([

            'judul' => $request->judul,

            'isi' => $request->isi,

            'id_penulis' => 1,

            'id_kategori' => $request->id_kategori,

            'gambar' => $namaGambar

        ]);

        return redirect('/admin/artikel');
    }

    public function editArtikel($id)
        {
            $artikel = Artikel::findOrFail($id);

            $kategori = KategoriArtikel::all();

            return view(
                'admin.edit_artikel',
                compact(
                    'artikel',
                    'kategori'
                )
            );
        }

    public function updateArtikel(
        Request $request,
        $id
    )
    {
        $artikel = Artikel::findOrFail($id);

        $data = [

            'judul' => $request->judul,
            'isi' => $request->isi,
            'id_kategori' => $request->id_kategori,

        ];

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $namaGambar =
                time().'_'.
                $file->getClientOriginalName();

            $file->move(
                public_path('upload/artikel'),
                $namaGambar
            );

            $data['gambar'] =
                $namaGambar;
        }

        $artikel->update($data);

        return redirect('/admin/artikel');
    }

    public function hapusArtikel($id)
    {
        $artikel = Artikel::findOrFail($id);

        $artikel->delete();

        return redirect(
            '/admin/artikel'
        );
    }

    public function adminKategori()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $kategori = KategoriArtikel::all();

        return view(
            'admin.kategori',
            compact('kategori')
        );
    }

    public function tambahKategori()
    {
        return view(
            'admin.tambah_kategori'
        );
    }

    public function simpanKategori(Request $request)
    {
        KategoriArtikel::create([
            'nama_kategori' =>
            $request->nama_kategori
        ]);

        return redirect(
            '/admin/kategori'
        );
    }

    public function editKategori($id)
    {
        $kategori = KategoriArtikel::findOrFail($id);

        return view(
            'admin.edit_kategori',
            compact('kategori')
        );
    }
    
    public function updateKategori(
        Request $request,
        $id
    )
    {
        $kategori = KategoriArtikel::findOrFail($id);

        $kategori->update([
            'nama_kategori' =>
            $request->nama_kategori
        ]);

        return redirect(
            '/admin/kategori'
        );
    }

    public function hapusKategori($id)
    {
        $kategori = KategoriArtikel::findOrFail($id);

        $kategori->delete();

        return redirect(
            '/admin/kategori'
        );
    }

    public function adminPenulis()
    {
        if ($redirect = $this->cekLogin()) {
            return $redirect;
        }

        $penulis = Penulis::all();

        return view(
            'admin.penulis',
            compact('penulis')
        );
    }

    public function tambahPenulis()
    {
        return view(
            'admin.tambah_penulis'
        );
    }

    public function simpanPenulis(Request $request)
    {
        $namaFoto = '';

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $namaFoto =
                time().'_'.
                $file->getClientOriginalName();

            $file->move(
                public_path('upload/penulis'),
                $namaFoto
            );
        }

        Penulis::create([

            'nama_depan' =>
            $request->nama_depan,

            'nama_belakang' =>
            $request->nama_belakang,

            'user_name' =>
            $request->user_name,

            'password' =>
            $request->password,

            'foto' =>
            $namaFoto

        ]);

        return redirect(
            '/admin/penulis'
        );
    }

    public function editPenulis($id)
    {
        $penulis = Penulis::findOrFail($id);

        return view(
            'admin.edit_penulis',
            compact('penulis')
        );
    }

    public function updatePenulis(
        Request $request,
        $id
    )
    {
        $penulis = Penulis::findOrFail($id);

        $data = [

            'nama_depan' =>
            $request->nama_depan,

            'nama_belakang' =>
            $request->nama_belakang,

            'user_name' =>
            $request->user_name,

            'password' =>
            $request->password

        ];

        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $namaFoto =
                time().'_'.
                $file->getClientOriginalName();

            $file->move(
                public_path('upload/penulis'),
                $namaFoto
            );

            $data['foto'] =
                $namaFoto;
        }

        $penulis->update($data);

        return redirect(
            '/admin/penulis'
        );
    }

    public function hapusPenulis($id)
    {
        $penulis = Penulis::findOrFail($id);

        $penulis->delete();

        return redirect(
            '/admin/penulis'
        );
    }

    private function cekLogin()
    {
        if (!session('login')) {
        return redirect('/login');
        }

        return null;
    }
}