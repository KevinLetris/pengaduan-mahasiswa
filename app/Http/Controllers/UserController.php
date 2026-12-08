<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function hanyaAdmin()
    {
        abort_unless(
            Auth::user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengelola pengguna.'
        );
    }

    public function index(Request $request)
    {
        $this->hanyaAdmin();

        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($request->role, ['admin', 'petugas', 'mahasiswa'])) {
            $query->where('role', $request->role);
        }

        $pengguna = $query->latest()->paginate(10)->withQueryString();

        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        $this->hanyaAdmin();

        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,petugas,mahasiswa',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        $this->hanyaAdmin();

        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $this->hanyaAdmin();

        $validasi = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'role' => 'required|in:admin,petugas,mahasiswa',
            'password' => 'nullable|string|min:8|confirmed',
        ];

        if ($pengguna->id === Auth::id()) {
            $validasi['role'] = [
                'required',
                Rule::in(['admin']),
            ];
        }

        $request->validate($validasi);

        $pengguna->name = $request->name;
        $pengguna->email = $request->email;
        $pengguna->role = $request->role;

        if ($request->filled('password')) {
            $pengguna->password = Hash::make($request->password);
        }

        $pengguna->save();

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        $this->hanyaAdmin();

        if ($pengguna->id === Auth::id()) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if (
            $pengguna->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Admin terakhir tidak dapat dihapus.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
