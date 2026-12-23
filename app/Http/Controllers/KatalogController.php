<?php

namespace App\Http\Controllers;

use App\Models\{Alat, Kategori};
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $alat = Alat::with('kategori')->cari($request)->orderBy('kode_alat')->paginate(9)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('katalog.index', compact('alat', 'kategori'));
    }

    public function show(Alat $alat)
    {
        return view('katalog.show', compact('alat'));
    }
}
