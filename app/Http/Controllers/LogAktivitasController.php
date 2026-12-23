<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $log = LogAktivitas::with('user')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('aktivitas', 'like', "%$v%")
                ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%$v%"))))
            ->when($request->jenis, fn ($q, $v) => $q->where('aktivitas', 'like', "$v%"))
            ->when($request->tanggal, fn ($q, $v) => $q->whereDate('waktu', $v))
            ->orderByDesc('id_log')->paginate(15)->withQueryString();

        return view('admin.log.index', compact('log'));
    }
}
