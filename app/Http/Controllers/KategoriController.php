<?php

namespace App\Http\Controllers;

use App\Models\{Kategori, LogAktivitas};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount('alat')
            ->when($request->q, fn ($q, $v) => $q->where('nama_kategori', 'like', "%$v%"));
        match ($request->urut) {
            'nama'  => $query->orderBy('nama_kategori'),
            'alat'  => $query->orderByDesc('alat_count'),
            default => $query->orderByDesc('id_kategori'),
        };
        $kategori = $query->paginate(10)->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama_kategori' => 'required|max:100', 'keterangan' => 'required']);
        Kategori::create($data);
        LogAktivitas::catat('Menambah kategori ' . $data['nama_kategori']);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($request->validate(['nama_kategori' => 'required|max:100', 'keterangan' => 'required']));
        LogAktivitas::catat('Memperbarui kategori ' . $kategori->nama_kategori);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        try {
            $kategori->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Kategori masih dipakai oleh alat.');
        }
        LogAktivitas::catat('Menghapus kategori ' . $kategori->nama_kategori);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
    }
}
