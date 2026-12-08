<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TanggapanController extends Controller
{
    public function store(Request $request, Pengaduan $pengaduan)
    {
        abort_unless(
            in_array(Auth::user()->role, ['admin', 'petugas']),
            403,
            'Hanya admin dan petugas yang dapat memberikan tanggapan.'
        );

        $validated = $request->validate([
            'isi_tanggapan' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        $isiTanggapan = trim($validated['isi_tanggapan']);

        if (mb_strlen($isiTanggapan) < 5) {
            return back()
                ->withErrors([
                    'isi_tanggapan' => 'Tanggapan minimal 5 karakter.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($pengaduan, $isiTanggapan) {
            Tanggapan::create([
                'pengaduan_id' => $pengaduan->id,
                'user_id' => Auth::id(),
                'isi_tanggapan' => $isiTanggapan,
            ]);

            if ($pengaduan->status === 'Menunggu') {
                $pengaduan->update([
                    'status' => 'Diproses',
                ]);
            }
        });

        return redirect()->route('pengaduan.show', $pengaduan->id)
            ->with('success', 'Tanggapan berhasil dikirim.');
    }
}
