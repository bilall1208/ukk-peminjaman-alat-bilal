<?php

namespace App\Http\Controllers;

use App\Models\{Alat, Peminjaman, Pengembalian};
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$query, $filter] = $this->query($request);
        $data = $query->paginate(20)->withQueryString();

        return view('laporan.index', $filter + compact('data'));
    }

    public function cetak(Request $request)
    {
        [$query, $filter] = $this->query($request);
        $data = $query->limit(500)->get();

        return view('laporan.cetak', $filter + compact('data'));
    }

    private function query(Request $request): array
    {
        $jenis = $request->input('jenis', 'peminjaman');
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());
        $judul = ['peminjaman' => 'Laporan peminjaman', 'pengembalian' => 'Laporan pengembalian',
            'stok' => 'Laporan stok dan kondisi alat'];
        abort_unless(isset($judul[$jenis]), 404);

        $query = match ($jenis) {
            'pengembalian' => Pengembalian::with('peminjaman.user')->whereBetween('tanggal_kembali', [$dari, $sampai]),
            'stok'         => Alat::with('kategori')->orderBy('kode_alat'),
            default        => Peminjaman::with('user')->whereBetween('tanggal_pengajuan', [$dari, $sampai]),
        };
        $judul = $judul[$jenis];

        return [$query, compact('jenis', 'dari', 'sampai', 'judul')];
    }
}
