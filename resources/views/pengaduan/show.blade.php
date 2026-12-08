<x-app-layout>
    <style>
        .detail-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .detail-container {
            max-width: 1100px;
            margin: auto;
        }

        .detail-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .detail-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .detail-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .detail-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 12px;
            padding: 25px;
            margin-top: 22px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .detail-heading {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .detail-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        .detail-alert {
            padding: 14px 17px;
            border-radius: 8px;
            margin-top: 18px;
            font-size: 13px;
        }

        .detail-success {
            background: #e9f8ef;
            border: 1px solid #b9e8ca;
            color: #218451;
        }

        .detail-error {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table th,
        .detail-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #eff0f5;
            text-align: left;
            vertical-align: top;
            font-size: 12px;
        }

        .detail-table th {
            width: 200px;
            color: #858b9b;
            font-weight: 700;
        }

        .detail-table td {
            color: #35394b;
            line-height: 1.8;
        }

        .detail-table tr:last-child th,
        .detail-table tr:last-child td {
            border-bottom: none;
        }

        .detail-content {
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .detail-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .status-menunggu {
            color: #b78324;
            background: #fff4df;
        }

        .status-diproses {
            color: #4772ca;
            background: #e9efff;
        }

        .status-selesai {
            color: #218451;
            background: #e5f7ed;
        }

        .status-ditolak {
            color: #d34f5e;
            background: #ffeded;
        }

        .detail-photo {
            display: block;
            max-width: 100%;
            width: auto;
            max-height: 350px;
            border-radius: 9px;
            border: 1px solid #e5e7ef;
            margin-top: 5px;
        }

        .detail-input {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e1e3eb;
            border-radius: 7px;
            background: #fafbfe;
            color: #35394b;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        .detail-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .detail-textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.7;
        }

        .detail-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .detail-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .detail-button:hover {
            transform: translateY(-2px);
        }

        .button-primary {
            background: #535fdf;
            color: white;
        }

        .button-green {
            background: #269a62;
            color: white;
        }

        .button-back {
            background: #e9eaf0;
            color: #555b6e;
        }

        .response-item {
            border: 1px solid #e8e9f0;
            border-radius: 9px;
            padding: 17px;
            margin-bottom: 12px;
            background: #fcfcff;
        }

        .response-item:last-child {
            margin-bottom: 0;
        }

        .response-name {
            font-size: 13px;
            font-weight: 800;
            color: #34394c;
        }

        .response-date {
            font-size: 10px;
            color: #969baa;
            margin-top: 4px;
        }

        .response-content {
            margin-top: 13px;
            color: #555b6e;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .response-empty {
            padding: 25px;
            text-align: center;
            background: #fafbfe;
            border-radius: 8px;
            color: #9297a7;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .detail-page {
                padding: 22px 14px;
            }

            .detail-title {
                font-size: 25px;
            }

            .detail-panel {
                padding: 18px;
            }

            .detail-table th {
                width: 115px;
            }

            .detail-table th,
            .detail-table td {
                padding: 12px 7px;
                font-size: 11px;
            }

            .detail-table th {
                overflow-wrap: anywhere;
            }

            .detail-button {
                width: 100%;
            }
        }
    </style>

    <div class="detail-page">
        <div class="detail-container">

            <div class="detail-eyebrow">COMPLAINT MANAGEMENT / 04</div>

            <h1 class="detail-title">Detail Pengaduan</h1>

            <p class="detail-subtitle">
                Informasi lengkap pengaduan dan riwayat penanganannya.
            </p>

            @if (session('success'))
                <div class="detail-alert detail-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="detail-alert detail-error">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="padding-left: 18px; margin-top: 7px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Informasi Pengaduan -->
            <div class="detail-panel">
                <h2 class="detail-heading">Informasi Pengaduan</h2>

                <p class="detail-caption">
                    DETAIL DATA LAPORAN MAHASISWA
                </p>

                <div style="overflow-x: auto;">
                    <table class="detail-table">
                        <tr>
                            <th>Nama Pelapor</th>
                            <td>{{ $pengaduan->user->name }}</td>
                        </tr>

                        <tr>
                            <th>Kategori</th>
                            <td>{{ $pengaduan->kategori->nama_kategori }}</td>
                        </tr>

                        <tr>
                            <th>Judul Pengaduan</th>
                            <td><strong>{{ $pengaduan->judul }}</strong></td>
                        </tr>

                        <tr>
                            <th>Isi Pengaduan</th>
                            <td class="detail-content">{{ $pengaduan->isi_pengaduan }}</td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($pengaduan->status === 'Menunggu')
                                    <span class="detail-status status-menunggu">MENUNGGU</span>
                                @elseif ($pengaduan->status === 'Diproses')
                                    <span class="detail-status status-diproses">DIPROSES</span>
                                @elseif ($pengaduan->status === 'Selesai')
                                    <span class="detail-status status-selesai">SELESAI</span>
                                @elseif ($pengaduan->status === 'Ditolak')
                                    <span class="detail-status status-ditolak">DITOLAK</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Foto Bukti</th>
                            <td>
                                @if ($pengaduan->foto)
                                    <a href="{{ asset('storage/' . $pengaduan->foto) }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <img src="{{ asset('storage/' . $pengaduan->foto) }}"
                                             alt="Foto Bukti Pengaduan"
                                             loading="lazy"
                                             referrerpolicy="no-referrer"
                                             class="detail-photo">
                                    </a>
                                @else
                                    <span style="color: #969baa;">Tidak ada foto bukti.</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Pengaduan</th>
                            <td>{{ $pengaduan->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Ubah Status -->
            @if (in_array(Auth::user()->role, ['admin', 'petugas']))
                <div class="detail-panel">
                    <h2 class="detail-heading">Ubah Status Pengaduan</h2>

                    <p class="detail-caption">
                        PERBARUI STATUS PENANGANAN LAPORAN
                    </p>

                    <form action="{{ route('pengaduan.status', $pengaduan->id) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <label for="status" class="detail-label">
                            Pilih Status
                        </label>

                        <select name="status"
                                id="status"
                                required
                                class="detail-input">

                            @foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $statusPilihan)
                                <option value="{{ $statusPilihan }}"
                                    {{ old('status', $pengaduan->status) == $statusPilihan ? 'selected' : '' }}>
                                    {{ $statusPilihan }}
                                </option>
                            @endforeach

                        </select>

                        @error('status')
                            <p class="detail-error">{{ $message }}</p>
                        @enderror

                        <div style="margin-top: 17px;">
                            <button type="submit" class="detail-button button-primary">
                                SIMPAN STATUS
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Riwayat Tanggapan -->
            <div class="detail-panel">
                <h2 class="detail-heading">Riwayat Tanggapan</h2>

                <p class="detail-caption">
                    RIWAYAT KOMUNIKASI DAN RESPONS PETUGAS
                </p>

                @forelse ($pengaduan->tanggapans as $tanggapan)
                    <div class="response-item">
                        <div class="response-name">
                            {{ $tanggapan->user->name }}
                        </div>

                        <div class="response-date">
                            {{ $tanggapan->created_at->format('d-m-Y H:i') }}
                        </div>

                        <p class="response-content">
                            {{ $tanggapan->isi_tanggapan }}
                        </p>
                    </div>
                @empty
                    <div class="response-empty">
                        Belum ada tanggapan dari petugas.
                    </div>
                @endforelse
            </div>

            <!-- Form Tanggapan -->
            @if (in_array(Auth::user()->role, ['admin', 'petugas']))
                <div class="detail-panel">
                    <h2 class="detail-heading">Berikan Tanggapan</h2>

                    <p class="detail-caption">
                        KIRIM RESPONS TERKAIT PENGADUAN MAHASISWA
                    </p>

                    <form action="{{ route('tanggapan.store', $pengaduan->id) }}"
                          method="POST">
                        @csrf

                        <label for="isi_tanggapan" class="detail-label">
                            Isi Tanggapan
                        </label>

                        <textarea name="isi_tanggapan"
                                  id="isi_tanggapan"
                                  rows="5"
                                  required
                                  minlength="5"
                                  maxlength="2000"
                                  placeholder="Tuliskan tanggapan petugas..."
                                  class="detail-input detail-textarea">{{ old('isi_tanggapan') }}</textarea>

                        @error('isi_tanggapan')
                            <p class="detail-error">{{ $message }}</p>
                        @enderror

                        <div style="margin-top: 17px;">
                            <button type="submit" class="detail-button button-green">
                                KIRIM TANGGAPAN
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div style="margin-top: 22px;">
                <a href="{{ route('pengaduan.index') }}"
                   class="detail-button button-back">
                    ← KEMBALI KE DAFTAR PENGADUAN
                </a>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / REPORT DETAILS
            </div>

        </div>
    </div>
</x-app-layout>
