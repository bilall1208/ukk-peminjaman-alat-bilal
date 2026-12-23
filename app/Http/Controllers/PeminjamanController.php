<?php

namespace App\Http\Controllers;

use App\Models\{Alat, LogAktivitas, Peminjaman, Persetujuan, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $role = Auth::user()->role;
        $tab = $request->input('tab', $role == 'petugas' ? 'diajukan' : '');

        $data = Peminjaman::with('user', 'detail.alat', 'pengembalian')
            ->when($role == 'peminjam', fn ($q) => $q->where('id_user', Auth::id()))
            ->when($tab == 'riwayat', fn ($q) => $q->whereHas('persetujuan'))
            ->when($tab && $tab != 'riwayat', fn ($q) => $q->where('status', $tab))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->tanggal, fn ($q, $v) => $q->whereDate('tanggal_pinjam', $v))
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('kode_peminjaman', 'like', "%$v%")
                ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%$v%"))))
            ->orderByDesc('id_peminjaman')->paginate(10)->withQueryString();

        $diajukan = Peminjaman::where('status', 'diajukan')->count();
        $disetujui = Peminjaman::where('status', 'disetujui')->count();

        return view("peminjaman.$role", compact('data', 'tab', 'diajukan', 'disetujui'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $this->cekPemilik($peminjaman);
        $peminjaman->load('user', 'detail.alat', 'persetujuan.petugas', 'pengembalian');

        return view('peminjaman.show', ['p' => $peminjaman]);
    }

    public function create()
    {
        $alat = Alat::orderBy('kode_alat')->limit(100)->get();
        $peminjam = User::where('role', 'peminjam')->where('status', 'aktif')->orderBy('nama')->get();

        return view('peminjaman.form', compact('alat', 'peminjam'));
    }

    public function store(Request $request)
    {
        $admin = Auth::user()->role == 'admin';
        $data = $request->validate([
            'id_user'                 => $admin ? 'required|exists:users,id_user' : 'nullable',
            'tanggal_pinjam'          => 'required|date|after_or_equal:today',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan'               => 'required',
            'qty'                     => 'required|array',
            'qty.*.*'                 => 'nullable|integer|min:0',
        ]);

        $items = [];
        foreach ($data['qty'] as $idAlat => $perKondisi) {
            $alat = Alat::findOrFail($idAlat);
            foreach (['baik', 'rusak_ringan', 'rusak_berat'] as $kondisi) {
                $jumlah = (int) ($perKondisi[$kondisi] ?? 0);
                if ($jumlah == 0) {
                    continue;
                }
                if ($jumlah > $alat->tersedia($kondisi)) {
                    return back()->withInput()->with('error', "Stok {$alat->nama_alat} ($kondisi) tidak mencukupi.");
                }
                $items[] = ['id_alat' => $idAlat, 'jumlah' => $jumlah, 'kondisi_pinjam' => $kondisi, 'keterangan' => '-'];
            }
        }
        if (!$items) {
            return back()->withInput()->with('error', 'Pilih minimal satu alat dengan jumlah 1 unit.');
        }

        // Atomik: COMMIT jika semua berhasil, ROLLBACK jika gagal
        DB::transaction(function () use ($data, $items, $admin) {
            $nomor = Peminjaman::max('id_peminjaman') + 1;
            $p = Peminjaman::create([
                'kode_peminjaman'         => 'PMJ-' . now()->format('md') . '-' . str_pad($nomor, 3, '0', STR_PAD_LEFT),
                'id_user'                 => $admin ? $data['id_user'] : Auth::id(),
                'tanggal_pengajuan'       => today()->toDateString(),
                'tanggal_pinjam'          => $data['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $data['tanggal_rencana_kembali'],
                'keperluan'               => $data['keperluan'],
                'status'                  => 'diajukan',
                'created_at'              => now(),
            ]);
            $p->detail()->createMany($items);
            LogAktivitas::catat('Mengajukan ' . $p->kode_peminjaman);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan terkirim.');
    }

    public function batal(Peminjaman $peminjaman)
    {
        $this->cekPemilik($peminjaman);
        abort_unless($peminjaman->status == 'diajukan', 403);
        $peminjaman->update(['status' => 'dibatalkan']);
        LogAktivitas::catat('Membatalkan ' . $peminjaman->kode_peminjaman);

        return back()->with('success', 'Pengajuan dibatalkan.');
    }

    public function putuskan(Request $request, Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->status == 'diajukan', 403);
        $data = $request->validate(
            ['keputusan' => 'required|in:disetujui,ditolak', 'catatan' => 'required_if:keputusan,ditolak'],
            ['catatan.required_if' => 'Catatan wajib diisi jika menolak.']
        );

        DB::transaction(function () use ($data, $peminjaman) {
            Persetujuan::create([
                'id_peminjaman'       => $peminjaman->id_peminjaman,
                'id_admin'            => Auth::id(),
                'tanggal_persetujuan' => now(),
                'keputusan'           => $data['keputusan'],
                'catatan'             => $data['catatan'] ?? '-',
            ]);
            $peminjaman->update(['status' => $data['keputusan']]);
            LogAktivitas::catat("Memutuskan {$peminjaman->kode_peminjaman}: {$data['keputusan']}");
        });

        return back()->with('success', 'Keputusan disimpan.');
    }

    public function serahkan(Peminjaman $peminjaman)
    {
        try {
            DB::statement('CALL sp_serahkan_alat(?)', [$peminjaman->id_peminjaman]);
        } catch (QueryException $e) {
            return back()->with('error', $e->errorInfo[2] ?? 'Gagal menyerahkan alat.');
        }
        LogAktivitas::catat('Menyerahkan ' . $peminjaman->kode_peminjaman);

        return redirect()->route('peminjaman.index', ['tab' => 'disetujui'])->with('success', 'Alat diserahkan.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load('detail.alat');
        $peminjam = User::where('role', 'peminjam')->orderBy('nama')->get();

        return view('peminjaman.edit', ['p' => $peminjaman, 'peminjam' => $peminjam]);
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $peminjaman->update($request->validate([
            'id_user'                 => 'required|exists:users,id_user',
            'tanggal_pinjam'          => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan'               => 'required',
        ]));
        LogAktivitas::catat('Memperbarui ' . $peminjaman->kode_peminjaman);

        return redirect()->route('peminjaman.index')->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status == 'dipinjam') {
            return back()->with('error', 'Alat masih dipinjam. Selesaikan pengembalian dulu.');
        }
        DB::transaction(function () use ($peminjaman) {
            if ($kembali = $peminjaman->pengembalian) {
                $kembali->detail()->delete();
                $kembali->delete();
            }
            $peminjaman->persetujuan()->delete();
            $peminjaman->detail()->delete();
            $peminjaman->delete();
            LogAktivitas::catat('Menghapus ' . $peminjaman->kode_peminjaman);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Transaksi dihapus.');
    }

    private function cekPemilik(Peminjaman $p): void
    {
        abort_if(Auth::user()->role == 'peminjam' && $p->id_user != Auth::id(), 403);
    }
}
