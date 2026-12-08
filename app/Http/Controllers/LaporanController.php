<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    private function hanyaAdmin()
    {
        abort_unless(
            Auth::user()->role === 'admin',
            403,
            'Hanya admin yang dapat mengakses laporan.'
        );
    }

    private function validasiFilter(Request $request)
    {
        $request->merge([
            'tanggal_awal' => $request->filled('tanggal_awal')
                ? trim($request->tanggal_awal)
                : null,
            'tanggal_akhir' => $request->filled('tanggal_akhir')
                ? trim($request->tanggal_akhir)
                : null,
            'status' => $request->filled('status')
                ? trim($request->status)
                : null,
        ]);

        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
            'status' => 'nullable|in:Menunggu,Diproses,Selesai,Ditolak',
        ], [
            'tanggal_akhir.after_or_equal' =>
                'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);
    }

    private function ambilDataPengaduan(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'user']);

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('created_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->latest()->get();
    }

    public function index(Request $request)
    {
        $this->hanyaAdmin();
        $this->validasiFilter($request);

        $pengaduan = $this->ambilDataPengaduan($request);

        $total = $pengaduan->count();
        $menunggu = $pengaduan->where('status', 'Menunggu')->count();
        $diproses = $pengaduan->where('status', 'Diproses')->count();
        $selesai = $pengaduan->where('status', 'Selesai')->count();
        $ditolak = $pengaduan->where('status', 'Ditolak')->count();

        return view('laporan.index', compact(
            'pengaduan',
            'total',
            'menunggu',
            'diproses',
            'selesai',
            'ditolak'
        ));
    }

    public function pdf(Request $request)
    {
        $this->hanyaAdmin();
        $this->validasiFilter($request);

        $pengaduan = $this->ambilDataPengaduan($request);

        $pdf = Pdf::loadView('laporan.pdf', compact('pengaduan'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengaduan.pdf');
    }
}
