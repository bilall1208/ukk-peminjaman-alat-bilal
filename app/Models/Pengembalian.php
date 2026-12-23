<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    public $timestamps = false;
    protected $guarded = [];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }
    public function detail()
    {
        return $this->hasMany(DetailPengembalian::class, 'id_pengembalian');
    }
    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id_user');
    }

    // Kode tampilan PGM-bulanTanggal-nomor (tidak disimpan di database)
    public function getKodeAttribute(): string
    {
        $tanggal = strtotime($this->created_at ?? $this->tanggal_kembali);

        return 'PGM-' . date('md', $tanggal) . '-' . str_pad($this->id_pengembalian, 3, '0', STR_PAD_LEFT);
    }
}
