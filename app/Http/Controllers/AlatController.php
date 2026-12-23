<?php

namespace App\Http\Controllers;

use App\Models\{Alat, Kategori, LogAktivitas};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $alat = Alat::with('kategori')->cari($request)->orderBy('kode_alat')->paginate(10)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $total = Alat::sum('jumlah_total');
        $layak = Alat::sum('jumlah_baik') + Alat::sum('jumlah_rusak_ringan')
            - Alat::dipinjam('baik') - Alat::dipinjam('rusak_ringan');
        $praktik = Alat::sum('jumlah_rusak_berat') - Alat::dipinjam('rusak_berat');

        return view('admin.alat.index', compact('alat', 'kategori', 'total', 'layak', 'praktik'));
    }

    public function create()
    {
        return view('admin.alat.form', ['alat' => null, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request, null);
        $data['stok_tersedia'] = $data['jumlah_total'];
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alat', 'public');
        }
        Alat::create($data);
        LogAktivitas::catat('Menambah ' . $data['kode_alat']);

        return redirect()->route('admin.alat.index')->with('success', 'Alat ditambahkan.');
    }

    public function edit(Alat $alat)
    {
        return view('admin.alat.form', ['alat' => $alat, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $this->data($request, $alat);

        // Jumlah per kondisi tidak boleh lebih kecil dari yang sedang dipinjam
        foreach (['baik', 'rusak_ringan', 'rusak_berat'] as $k) {
            $pinjam = Alat::dipinjam($k, $alat->id_alat);
            if ($data["jumlah_$k"] < $pinjam) {
                return back()->withInput()->with('error', "Jumlah $k minimal $pinjam karena sedang dipinjam.");
            }
        }
        $data['stok_tersedia'] = $data['jumlah_total'] - ($alat->jumlah_total - $alat->stok_tersedia);

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $data['foto'] = $request->file('foto')->store('alat', 'public');
        }
        $alat->update($data);
        LogAktivitas::catat('Memperbarui ' . $alat->kode_alat);

        return redirect()->route('admin.alat.index')->with('success', 'Alat diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        try {
            $alat->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Alat sudah dipakai di transaksi, tidak bisa dihapus.');
        }
        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }
        LogAktivitas::catat('Menghapus ' . $alat->kode_alat);

        return redirect()->route('admin.alat.index')->with('success', 'Alat dihapus.');
    }

    private function data(Request $request, ?Alat $alat): array
    {
        $data = $request->validate([
            'id_kategori'         => 'required|exists:kategori,id_kategori',
            'kode_alat'           => 'required|max:30|unique:alat,kode_alat' . ($alat ? ",{$alat->id_alat},id_alat" : ''),
            'nama_alat'           => 'required|max:100',
            'merk'                => 'required|max:100',
            'spesifikasi'         => 'required',
            'jumlah_baik'         => 'required|integer|min:0',
            'jumlah_rusak_ringan' => 'required|integer|min:0',
            'jumlah_rusak_berat'  => 'required|integer|min:0',
            'lokasi'              => 'required|max:100',
            'foto'                => 'nullable|image|max:2048',
        ]);
        unset($data['foto']);

        $data['jumlah_total'] = $data['jumlah_baik'] + $data['jumlah_rusak_ringan'] + $data['jumlah_rusak_berat'];
        $data['kondisi'] = match ((int) max($data['jumlah_baik'], $data['jumlah_rusak_ringan'], $data['jumlah_rusak_berat'])) {
            (int) $data['jumlah_baik']         => 'baik',
            (int) $data['jumlah_rusak_ringan'] => 'rusak_ringan',
            default                            => 'rusak_berat',
        };

        return $data;
    }
}
