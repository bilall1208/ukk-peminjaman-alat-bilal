<?php

namespace App\Http\Controllers;

use App\Models\{LogAktivitas, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->addSelect(['terakhir' => LogAktivitas::selectRaw('MAX(waktu)')->whereColumn('log_aktivitas.id_user', 'users.id_user')])
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($w) => $w->where('nama', 'like', "%$cari%")->orWhere('username', 'like', "%$cari%")))
            ->when($request->role, fn ($q, $v) => $q->where('role', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('id_user')->paginate(10)->withQueryString();
        $total = User::count();
        $aktif = User::where('status', 'aktif')->count();

        return view('admin.users.index', compact('users', 'total', 'aktif'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(null));
        $data['created_at'] = now();
        User::create($data);
        LogAktivitas::catat('Menambah pengguna ' . $data['username']);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->aturan($user));
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($user->id_user == Auth::id() && ($data['status'] != 'aktif' || $data['role'] != 'admin')) {
            return back()->with('error', 'Tidak bisa menonaktifkan atau mengubah peran akun sendiri.');
        }
        $user->update($data);
        LogAktivitas::catat('Memperbarui pengguna ' . $user->username);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna diperbarui.');
    }

    public function nonaktifkan(User $user)
    {
        if ($user->id_user == Auth::id()) {
            return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }
        $user->update(['status' => 'nonaktif']);
        LogAktivitas::catat('Memperbarui status ' . $user->username . ' menjadi nonaktif');

        return redirect()->route('admin.users.index')->with('success', 'Akun dinonaktifkan.');
    }

    public function destroy(User $user)
    {
        if ($user->id_user == Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        try {
            $user->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Akun sudah punya riwayat. Gunakan Nonaktifkan.');
        }
        LogAktivitas::catat('Menghapus pengguna ' . $user->username);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna dihapus.');
    }

    private function aturan(?User $user): array
    {
        return [
            'nama'     => 'required|max:100',
            'username' => 'required|max:50|unique:users,username' . ($user ? ",{$user->id_user},id_user" : ''),
            'password' => ($user ? 'nullable' : 'required') . '|min:6',
            'email'    => 'required|email|max:100',
            'no_hp'    => 'required|max:20',
            'alamat'   => 'required',
            'role'     => 'required|in:admin,petugas,peminjam',
            'status'   => 'required|in:aktif,nonaktif',
        ];
    }
}
