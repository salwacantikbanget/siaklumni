<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // LIHAT
    public function index()
    {
        $data = User::withCount('alumni')->orderBy('role')->orderBy('name')->get();

        return view('admin.akun.index', compact('data'));
    }

    // TAMBAH (form)
    public function create()
    {
        return view('admin.akun.create');
    }

    // TAMBAH (simpan)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => ['required', Rule::in(['admin', 'kaprodi', 'alumni'])],
            'password' => 'required|string|min:8',
        ]);

        User::create($data);

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    // UBAH (form)
    public function edit(User $user)
    {
        return view('admin.akun.edit', ['item' => $user]);
    }

    // UBAH (simpan)
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role'     => ['required', Rule::in(['admin', 'kaprodi', 'alumni'])],
            'password' => 'nullable|string|min:8',
        ]);

        // peran akun sendiri tidak boleh diubah
        if ($user->id === $request->user()->id) {
            $data['role'] = $user->role;
        }

        // password hanya diganti kalau diisi
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil diubah.');
    }

    // HAPUS
    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if ($user->alumni()->exists()) {
            return back()->with('error', 'Akun ini punya data alumni. Hapus data alumninya dulu lewat Kelola Data Alumni.');
        }

        $user->delete();

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}