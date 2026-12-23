<?php

namespace App\Http\Controllers;

use App\Models\{Alat, DetailPeminjaman, DetailPengembalian, Kategori, LogAktivitas, Peminjaman, Pengembalian};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;
        // Peminjam hanya melihat datanya sendiri
        $pinjam = fn () => Peminjaman::query()->when($role == 'peminjam', fn ($q) => $q->where('id_user', Auth::id()));
        $status = fn ($s) => $pinjam()->where('status', $s)->count();
        $proses = Pengembalian::where('status', 'proses')
            ->whereIn('id_peminjaman', $pinjam()->select('id_peminjaman'))->count();
        $dua = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);

        // Setiap kartu: [judul, angka, keterangan, ikon]
        if ($role == 'admin') {
            $dipinjam = DetailPeminjaman::whereIn('id_peminjaman', Peminjaman::where('status', 'dipinjam')->select('id_peminjaman'))->sum('jumlah');
            $kembali = DetailPengembalian::whereIn('id_pengembalian', Pengembalian::where('status', 'selesai')
                ->where('tanggal_kembali', '>=', now()->startOfWeek()->toDateString())->select('id_pengembalian'))->sum('jumlah_dikembalikan');
            $kartu = [
                ['Unit terdaftar', Alat::sum('jumlah_total'), Kategori::count() . ' kategori aktif', 'kotak'],
                ['Sedang dipinjam', $dipinjam, $status('dipinjam') . ' transaksi aktif', 'papan'],
                ['Menunggu tinjauan', $status('diajukan'), 'Pengajuan baru', 'cek'],
                ['Kembali pekan ini', $kembali, 'Unit diverifikasi', 'balik'],
            ];
        } elseif ($role == 'petugas') {
            $tempo = Peminjaman::where('status', 'dipinjam')->whereDate('tanggal_rencana_kembali', today())->count();
            $kartu = [
                ['Perlu persetujuan', $dua($status('diajukan')), 'Menunggu keputusan', 'cek'],
                ['Siap diserahkan', $dua($status('disetujui')), 'Stok belum dikurangi', 'kotak'],
                ['Dalam verifikasi', $dua($proses), 'Pengembalian proses', 'balik'],
                ['Jatuh tempo hari ini', $dua($tempo), 'Perlu dipantau', 'kalender'],
            ];
        } else {
            $tempo = $pinjam()->where('status', 'dipinjam')->min('tanggal_rencana_kembali');
            $kartu = [
                ['Pengajuan aktif', $dua($status('diajukan') + $status('disetujui')), $status('diajukan') . ' menunggu tinjauan', 'papan'],
                ['Sedang dipinjam', $dua($status('dipinjam')), $tempo ? 'Jatuh tempo ' . date('d/m', strtotime($tempo)) : 'Tidak ada', 'kotak'],
                ['Riwayat selesai', $dua($status('selesai')), 'Semua transaksi', 'cek'],
                ['Pengembalian', $dua($proses), 'Dalam pemeriksaan', 'balik'],
            ];
        }

        // Tren 7 hari terakhir (cukup 1 query)
        $jumlah = Peminjaman::where('tanggal_pengajuan', '>=', today()->subDays(6)->toDateString())
            ->selectRaw('tanggal_pengajuan, COUNT(*) AS total')->groupBy('tanggal_pengajuan')
            ->pluck('total', 'tanggal_pengajuan');
        $tren = collect(range(6, 0))->map(fn ($i) => [
            'hari'  => today()->subDays($i)->locale('id')->translatedFormat('D'),
            'total' => $jumlah[today()->subDays($i)->toDateString()] ?? 0,
        ]);

        $log = $role == 'admin' ? LogAktivitas::with('user')->orderByDesc('id_log')->limit(3)->get() : collect();
        $transaksi = $pinjam()->with('user', 'detail.alat', 'pengembalian')->orderByDesc('id_peminjaman')->limit(3)->get();
        $antrean = $status('diajukan');

        return view('dashboard', compact('role', 'kartu', 'tren', 'log', 'transaksi', 'antrean'));
    }
}
