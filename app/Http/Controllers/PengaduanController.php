<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    private function isAdminOrPetugas()
    {
        return in_array(Auth::user()->role, ['admin', 'petugas']);
    }

    private function hanyaMahasiswa()
    {
        abort_unless(
            Auth::user()->role === 'mahasiswa',
            403,
            'Hanya mahasiswa yang dapat membuat pengaduan.'
        );
    }

    public function index(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'user']);

        if (!$this->isAdminOrPetugas()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi_pengaduan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kategori', function ($kategori) use ($search) {
                        $kategori->where('nama_kategori', 'like', "%{$search}%");
                    });
            });
        }

        $daftarStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

        if (in_array($request->status, $daftarStatus)) {
            $query->where('status', $request->status);
        }

        $pengaduan = $query->latest()->paginate(10)->withQueryString();

        $search = $request->search;
        $status = $request->status;

        return view('pengaduan.index', compact(
            'pengaduan',
            'search',
            'status'
        ));
    }

    public function create()
    {
        $this->hanyaMahasiswa();

        $kategori = KategoriPengaduan::all();

        return view('pengaduan.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $this->hanyaMahasiswa();

        $request->validate([
            'kategori_pengaduan_id' => 'required|integer|exists:kategori_pengaduans,id',
            'judul' => 'required|string|max:150',
            'isi_pengaduan' => 'required|string|max:5000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'kategori_pengaduan_id' => $request->kategori_pengaduan_id,
            'judul' => $request->judul,
            'isi_pengaduan' => $request->isi_pengaduan,
            'foto' => $foto,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function show(Pengaduan $pengaduan)
    {
        if (!$this->isAdminOrPetugas()) {
            abort_unless(
                $pengaduan->user_id == Auth::id(),
                403,
                'Anda tidak memiliki akses ke pengaduan ini.'
            );
        }

        $pengaduan->load(['kategori', 'user', 'tanggapans.user']);

        return view('pengaduan.show', compact('pengaduan'));
    }

    public function edit(Pengaduan $pengaduan)
    {
        $bolehEdit = Auth::user()->role === 'admin'
            || (
                Auth::user()->role === 'mahasiswa'
                && $pengaduan->user_id == Auth::id()
                && $pengaduan->status === 'Menunggu'
            );

        abort_unless(
            $bolehEdit,
            403,
            'Anda tidak memiliki akses untuk mengedit pengaduan ini.'
        );

        $kategori = KategoriPengaduan::all();

        return view('pengaduan.edit', compact('pengaduan', 'kategori'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        $bolehEdit = Auth::user()->role === 'admin'
            || (
                Auth::user()->role === 'mahasiswa'
                && $pengaduan->user_id == Auth::id()
                && $pengaduan->status === 'Menunggu'
            );

        abort_unless(
            $bolehEdit,
            403,
            'Anda tidak memiliki akses untuk mengubah pengaduan ini.'
        );

        $request->validate([
            'kategori_pengaduan_id' => 'required|integer|exists:kategori_pengaduans,id',
            'judul' => 'required|string|max:150',
            'isi_pengaduan' => 'required|string|max:5000',
        ]);

        $pengaduan->update($request->only([
            'kategori_pengaduan_id',
            'judul',
            'isi_pengaduan',
        ]));

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        abort_unless(
            $this->isAdminOrPetugas(),
            403,
            'Hanya admin dan petugas yang dapat mengubah status.'
        );

        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai,Ditolak',
        ]);

        $pengaduan->update([
            'status' => $request->status,
        ]);

        return redirect()->route('pengaduan.show', $pengaduan->id)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        abort_unless(
            Auth::user()->role === 'admin',
            403,
            'Hanya admin yang dapat menghapus pengaduan.'
        );

        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}
