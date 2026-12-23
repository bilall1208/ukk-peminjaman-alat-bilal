<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    public $timestamps = false;
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function detail()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman');
    }
    public function persetujuan()
    {
        return $this->hasOne(Persetujuan::class, 'id_peminjaman');
    }
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman');
    }

    // Contoh: "Laptop +1 lainnya · 3 unit"
    public function ringkasan(): string
    {
        $nama = $this->detail->pluck('alat.nama_alat')->unique();
        $lain = $nama->count() > 1 ? ' +' . ($nama->count() - 1) . ' lainnya' : '';

        return $nama->first() . $lain . ' · ' . $this->detail->sum('jumlah') . ' unit';
    }

    public function statusTampil(): string
    {
        return $this->status == 'dipinjam' && $this->pengembalian ? 'proses' : $this->status;
    }
}
