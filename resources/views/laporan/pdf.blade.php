<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan Mahasiswa</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 12px;
        }

        .header h2 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .header p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #777;
            padding: 7px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #e5e7eb;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN PENGADUAN MAHASISWA</h2>
        <p>Rekapitulasi Data Pengaduan</p>
        <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <p><strong>Total Pengaduan:</strong> {{ $pengaduan->count() }} laporan</p>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="15%">Nama Pelapor</th>
                <th width="15%">Kategori</th>
                <th width="20%">Judul Pengaduan</th>
                <th width="25%">Isi Pengaduan</th>
                <th width="10%">Status</th>
                <th width="11%">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pengaduan as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->isi_pengaduan }}</td>
                    <td class="center">{{ $item->status }}</td>
                    <td class="center">
                        {{ $item->created_at->format('d-m-Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data pengaduan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui Sistem Pengaduan Mahasiswa
    </div>

</body>
</html>
