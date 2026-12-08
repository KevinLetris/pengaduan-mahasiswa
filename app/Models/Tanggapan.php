<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $fillable = [
        'pengaduan_id',
        'user_id',
        'isi_tanggapan',
    ];

    // Relasi ke pengaduan
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    // Relasi ke pengguna yang memberikan tanggapan
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
