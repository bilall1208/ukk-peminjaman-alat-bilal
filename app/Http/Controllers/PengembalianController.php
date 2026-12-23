<?php

namespace App\Http\Controllers;

use App\Models\{LogAktivitas, Peminjaman, Pengembalian};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $role = Auth::user()->role;
        if ($role == 'peminjam') {
            return $this->create($request);
        }

        $data = Pengembalian::with('peminjaman.user')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->tanggal, fn ($q, $v) => $q->whereDate('tanggal_kembali', $v))
            ->when($request->q, fn ($q, $v) => $q->whereHas('peminjaman', fn ($p) => $p->where('kode_peminjaman', 'like', "%$v%")
                ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%$v%"))))
            ->orderByDesc('id_pengembalian')->paginate(10)->withQueryString();
        $proses = Pengembalian::where('status', 'proses')->count();

        return view("pengembalian.$role", compact('data', 'proses'));
    }

    // Form pengajuan pengembalian (Peminjam & Admin)
    public function create(Request $request)
    {
        $milik = fn ($q) => $q->when(Auth::user()->role == 'peminjam', fn ($w) => $w->where('id_user', Auth::id()));

        $aktif = $milik(Peminjaman::with('user', 'detail.alat')->where('status', 'dipinjam')->doesntHave('pengembalian'))
            ->orderBy('tanggal_rencana_kembali')->get();
        $pilih = $aktif->firstWhere('id_peminjaman', $request->peminjaman) ?? $aktif->first();
        $riwayat = Pengembalian::with('peminjaman.detail.alat')
            ->whereIn('id_peminjaman', $milik(Peminjaman::query())->select('id_peminjaman'))
            ->orderByDesc('id_pengembalian')->paginate(5);

        return view('pengembalian.ajukan', compact('aktif', 'pilih', 'riwayat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_peminjaman'   => 'required|exists:peminjaman,id_peminjaman',
            'tanggal_kembali' => 'required|date|before_or_equal:today',
        ]);
        $p = Peminjaman::findOrFail($data['id_peminjaman']);
        abort_if(Auth::user()->role == 'peminjam' && $p->id_user != Auth::id(), 403);
        abort_unless($p->status == 'dipinjam' && !$p->pengembalian, 403);
        if ($data['tanggal_kembali'] < $p->tanggal_pengajuan) {
            return back()->with('error', 'Tanggal kembali tidak boleh sebelum tanggal pengajuan.');
        }

        $k = Pengembalian::create($data + ['catatan' => '-', 'status' => 'proses', 'created_at' => now()]);
        LogAktivitas::catat('Mengajukan ' . $k->kode);

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian diajukan.');
    }

    public function formVerifikasi(Pengembalian $pengembalian)
    {
        $pengembalian->load('peminjaman.user', 'peminjaman.detail.alat', 'detail.alat');
        $p = $pengembalian->peminjaman;
        $denda = $this->denda($p, $pengembalian->tanggal_kembali);
        $telat = max(0, (int) ((strtotime($pengembalian->tanggal_kembali) - strtotime($p->tanggal_rencana_kembali)) / 86400));

        return view('pengembalian.verifikasi', ['k' => $pengembalian, 'denda' => $denda, 'telat' => $telat]);
    }

    public function verifikasi(Request $request, Pengembalian $pengembalian)
    {
        abort_unless($pengembalian->status == 'proses', 403);
        $data = $request->validate([
            'hasil'        => 'required|array',
            'hasil.*.*'    => 'nullable|integer|min:0',
            'keterangan.*' => 'nullable',
            'catatan'      => 'nullable',
        ]);
        $pinjam = $pengembalian->peminjaman;

        foreach ($pinjam->detail as $d) {
            if (array_sum($data['hasil'][$d->id_detail] ?? []) != $d->jumlah) {
                return back()->withInput()->with('error', "Total {$d->alat->nama_alat} ({$d->kondisi_pinjam}) harus {$d->jumlah} unit.");
            }
        }

        DB::transaction(function () use ($data, $pengembalian, $pinjam) {
            foreach ($pinjam->detail as $d) {
                foreach (['baik', 'rusak_ringan', 'rusak_berat', 'hilang'] as $kondisi) {
                    $jumlah = (int) ($data['hasil'][$d->id_detail][$kondisi] ?? 0);
                    if ($jumlah == 0) {
                        continue;
                    }
                    // Trigger database memperbarui stok
                    $pengembalian->detail()->create([
                        'id_alat'             => $d->id_alat,
                        'jumlah_dikembalikan' => $jumlah,
                        'kondisi_awal'        => $d->kondisi_pinjam,
                        'kondisi_alat'        => $kondisi,
                        'keterangan'          => $data['keterangan'][$d->id_detail] ?? '-',
                    ]);
                }
            }
            $pengembalian->update([
                'id_petugas' => Auth::id(),
                'catatan'    => $data['catatan'] ?? '-',
                'status'     => 'selesai',
                'denda'      => $this->denda($pinjam, $pengembalian->tanggal_kembali),
            ]);
            $pinjam->update(['status' => 'selesai']);
            LogAktivitas::catat('Memverifikasi ' . $pengembalian->kode);
        });

        return redirect()->route('pengembalian.index')->with('success', 'Verifikasi selesai.');
    }

    public function edit(Pengembalian $pengembalian)
    {
        $pengembalian->load('peminjaman', 'petugas', 'detail.alat');

        return view('pengembalian.edit', ['k' => $pengembalian]);
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $data = $request->validate(['tanggal_kembali' => 'required|date', 'catatan' => 'nullable']);
        $data['catatan'] ??= '-';
        if ($pengembalian->status == 'selesai') {
            $data['denda'] = $this->denda($pengembalian->peminjaman, $data['tanggal_kembali']);
        }
        $pengembalian->update($data);
        LogAktivitas::catat('Memperbarui ' . $pengembalian->kode);

        return redirect()->route('pengembalian.index')->with('success', 'Koreksi disimpan.');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        if ($pengembalian->status == 'selesai') {
            return back()->with('error', 'Data selesai sudah mengubah stok. Hapus lewat transaksi peminjamannya.');
        }
        $pengembalian->delete();
        LogAktivitas::catat('Menghapus ' . $pengembalian->kode);

        return redirect()->route('pengembalian.index')->with('success', 'Data dihapus.');
    }

    private function denda(Peminjaman $p, $tanggalKembali): int
    {
        return DB::selectOne('SELECT fn_hitung_denda(?, ?) AS denda', [$p->tanggal_rencana_kembali, $tanggalKembali])->denda;
    }
}
