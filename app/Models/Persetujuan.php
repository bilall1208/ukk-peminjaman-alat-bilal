<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persetujuan extends Model
{
    protected $table = 'persetujuan';
    protected $primaryKey = 'id_persetujuan';
    public $timestamps = false;
    protected $guarded = [];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }
}
