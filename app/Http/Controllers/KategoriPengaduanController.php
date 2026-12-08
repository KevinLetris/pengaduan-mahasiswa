<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriPengaduanController extends Controller
{
    private function hanyaAdmin()
    {
        abort_unless(
            Auth::user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengelola kategori pengaduan.'
        );
    }

    public function index()
    {
        $this->hanyaAdmin();

        $kategori = KategoriPengaduan::latest()->get();

        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        $this->hanyaAdmin();

        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'nama_kategori' => 'required|max:100',
            'deskripsi' => 'nullable',
        ]);

        KategoriPengaduan::create($request->only([
            'nama_kategori',
            'deskripsi'
        ]));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriPengaduan $kategori)
    {
        $this->hanyaAdmin();

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriPengaduan $kategori)
    {
        $this->hanyaAdmin();

        $request->validate([
            'nama_kategori' => 'required|max:100',
            'deskripsi' => 'nullable',
        ]);

        $kategori->update($request->only([
            'nama_kategori',
            'deskripsi'
        ]));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriPengaduan $kategori)
    {
        $this->hanyaAdmin();

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
