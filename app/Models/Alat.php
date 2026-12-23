<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    public $timestamps = false;
    protected $guarded = [];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // Jumlah yang sedang dipinjam per kondisi
    public static function dipinjam(string $kondisi, $idAlat = null): int
    {
        return (int) DetailPeminjaman::where('kondisi_pinjam', $kondisi)
            ->when($idAlat, fn ($q) => $q->where('id_alat', $idAlat))
            ->whereIn('id_peminjaman', Peminjaman::where('status', 'dipinjam')->select('id_peminjaman'))
            ->sum('jumlah');
    }

    public function tersedia(string $kondisi): int
    {
        return max(0, $this->{'jumlah_' . $kondisi} - self::dipinjam($kondisi, $this->id_alat));
    }

    // Pencarian dan filter untuk inventaris & katalog
    public function scopeCari($query, $request)
    {
        $kondisi = in_array($request->kondisi, ['baik', 'rusak_ringan', 'rusak_berat']) ? $request->kondisi : null;

        return $query
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama_alat', 'like', "%$v%")
                ->orWhere('kode_alat', 'like', "%$v%")->orWhere('merk', 'like', "%$v%")))
            ->when($request->kategori, fn ($q, $v) => $q->where('id_kategori', $v))
            ->when($kondisi, fn ($q, $v) => $q->where("jumlah_$v", '>', 0));
    }
}
