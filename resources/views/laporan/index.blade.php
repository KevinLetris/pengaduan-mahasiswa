<x-app-layout>
    <style>
        .report-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .report-container {
            max-width: 1400px;
            margin: auto;
        }

        .report-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .report-title {
            color: #191d2b;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .report-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .report-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 25px;
            margin-top: 24px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .report-section-title {
            color: #252938;
            font-size: 16px;
            font-weight: 800;
        }

        .report-section-caption {
            color: #969baa;
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .report-filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-top: 22px;
        }

        .report-label {
            display: block;
            color: #41465a;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .report-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #e1e3eb;
            border-radius: 7px;
            background: #fafbfe;
            color: #35394b;
            font-size: 12px;
            outline: none;
        }

        .report-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
        }

        .report-button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .report-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .4px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .report-button:hover {
            transform: translateY(-2px);
        }

        .report-filter-button {
            color: white;
            background: #535fdf;
        }

        .report-filter-button:hover {
            background: #414dcc;
        }

        .report-reset-button {
            color: #555b6e;
            background: #e9eaf0;
        }

        .report-reset-button:hover {
            background: #dfe1e9;
        }

        .report-pdf-button {
            color: white;
            background: #bd465a;
        }

        .report-pdf-button:hover {
            background: #a6384c;
        }

        .report-print-button {
            color: white;
            background: #33394c;
        }

        .report-print-button:hover {
            background: #222738;
        }

        .report-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-top: 24px;
        }

        .report-stat-card {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 11px;
            padding: 19px;
            box-shadow: 0 4px 14px rgba(30,35,60,.025);
        }

        .report-stat-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--stat-color);
        }

        .report-stat-label {
            color: #858b9b;
            font-size: 11px;
            font-weight: 600;
        }

        .report-stat-number {
            color: #252938;
            font-size: 28px;
            font-weight: 800;
            margin-top: 8px;
        }

        .report-stat-total { --stat-color: #626de5; }
        .report-stat-wait { --stat-color: #d7a43d; }
        .report-stat-process { --stat-color: #df8747; }
        .report-stat-done { --stat-color: #42a77b; }
        .report-stat-reject { --stat-color: #d85b69; }

        .report-table-wrapper {
            overflow-x: auto;
            margin-top: 20px;
            border: 1px solid #e7e8ef;
            border-radius: 9px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .report-table th {
            background: #f3f4f9;
            color: #555b70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .6px;
            text-align: left;
            padding: 15px 13px;
            border-bottom: 1px solid #e7e8ef;
            white-space: nowrap;
        }

        .report-table td {
            color: #555b6e;
            font-size: 12px;
            padding: 14px 13px;
            border-bottom: 1px solid #eff0f5;
        }

        .report-table tbody tr:hover {
            background: #fafaff;
        }

        .report-table tbody tr:last-child td {
            border-bottom: none;
        }

        .report-number {
            color: #858b9b;
            font-weight: 700;
            text-align: center;
        }

        .report-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .report-status-menunggu {
            background: #fff5dc;
            color: #a97819;
        }

        .report-status-diproses {
            background: #fff0e4;
            color: #bd6b30;
        }

        .report-status-selesai {
            background: #e5f7ed;
            color: #278457;
        }

        .report-status-ditolak {
            background: #ffebee;
            color: #bd465a;
        }

        .report-empty {
            padding: 35px !important;
            text-align: center;
            color: #969baa !important;
        }

        .report-footer {
            color: #a0a4b0;
            font-size: 10px;
            letter-spacing: 1.5px;
            text-align: right;
            margin-top: 22px;
        }

        @media (max-width: 900px) {
            .report-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .report-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .report-page {
                padding: 22px 14px;
            }

            .report-title {
                font-size: 25px;
            }

            .report-panel {
                padding: 18px;
            }

            .report-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .report-filter-grid {
                grid-template-columns: 1fr;
            }

            .report-button-row {
                flex-direction: column;
            }

            .report-button {
                width: 100%;
            }
        }

        @media print {
            @page {
                size: landscape;
                margin: 15mm;
            }

            body {
                background: white !important;
                color: black !important;
            }

            nav,
            header,
            button,
            form,
            .report-button-row,
            .report-footer {
                display: none !important;
            }

            .report-page {
                padding: 0 !important;
                min-height: auto !important;
            }

            .report-panel,
            .report-stat-card {
                box-shadow: none !important;
                break-inside: avoid;
            }

            .report-table-wrapper {
                overflow: visible !important;
            }

            .report-table {
                min-width: 100% !important;
            }

            .report-table th,
            .report-table td {
                color: black !important;
                border: 1px solid #ccc !important;
            }

            .report-stat-number {
                color: black !important;
            }
        }
    </style>

    <div class="report-page">
        <div class="report-container">

            <div class="report-eyebrow">
                SYSTEM ADMINISTRATION / 12
            </div>

            <h1 class="report-title">
                Laporan Pengaduan
            </h1>

            <p class="report-subtitle">
                Rekapitulasi dan pemantauan data pengaduan mahasiswa.
            </p>

            <div class="report-panel">

                <h2 class="report-section-title">
                    Filter Laporan
                </h2>

                <p class="report-section-caption">
                    ATUR PERIODE DAN STATUS PENGADUAN
                </p>

                <form method="GET" action="{{ route('laporan.index') }}">

                    <div class="report-filter-grid">

                        <div>
                            <label for="tanggal_awal" class="report-label">
                                Tanggal Awal
                            </label>

                            <input type="date"
                                   id="tanggal_awal"
                                   name="tanggal_awal"
                                   value="{{ request('tanggal_awal') }}"
                                   class="report-input">
                        </div>

                        <div>
                            <label for="tanggal_akhir" class="report-label">
                                Tanggal Akhir
                            </label>

                            <input type="date"
                                   id="tanggal_akhir"
                                   name="tanggal_akhir"
                                   value="{{ request('tanggal_akhir') }}"
                                   class="report-input">
                        </div>

                        <div>
                            <label for="status" class="report-label">
                                Status Pengaduan
                            </label>

                            <select name="status"
                                    id="status"
                                    class="report-input">

                                <option value="">Semua Status</option>

                                @foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $item)
                                    <option value="{{ $item }}"
                                        {{ request('status') == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>

                    <div class="report-button-row">
                        <button type="submit"
                                class="report-button report-filter-button">
                            TERAPKAN FILTER
                        </button>

                        <a href="{{ route('laporan.index') }}"
                           class="report-button report-reset-button">
                            RESET FILTER
                        </a>
                    </div>

                </form>

                <div class="report-button-row">
                    <a href="{{ route('laporan.pdf', request()->query()) }}"
                       class="report-button report-pdf-button">
                        DOWNLOAD PDF
                    </a>

                    <button type="button"
                            onclick="window.print()"
                            class="report-button report-print-button">
                        CETAK LAPORAN
                    </button>
                </div>

            </div>

            <div class="report-stats">

                <div class="report-stat-card report-stat-total">
                    <p class="report-stat-label">Total Pengaduan</p>
                    <h3 class="report-stat-number">{{ $total }}</h3>
                </div>

                <div class="report-stat-card report-stat-wait">
                    <p class="report-stat-label">Menunggu</p>
                    <h3 class="report-stat-number">{{ $menunggu }}</h3>
                </div>

                <div class="report-stat-card report-stat-process">
                    <p class="report-stat-label">Diproses</p>
                    <h3 class="report-stat-number">{{ $diproses }}</h3>
                </div>

                <div class="report-stat-card report-stat-done">
                    <p class="report-stat-label">Selesai</p>
                    <h3 class="report-stat-number">{{ $selesai }}</h3>
                </div>

                <div class="report-stat-card report-stat-reject">
                    <p class="report-stat-label">Ditolak</p>
                    <h3 class="report-stat-number">{{ $ditolak }}</h3>
                </div>

            </div>

            <div class="report-panel">

                <h2 class="report-section-title">
                    Data Pengaduan
                </h2>

                <p class="report-section-caption">
                    DAFTAR PENGADUAN BERDASARKAN FILTER YANG DIPILIH
                </p>

                <div class="report-table-wrapper">
                    <table class="report-table">

                        <thead>
                            <tr>
                                <th style="text-align:center;">NO</th>
                                <th>NAMA PELAPOR</th>
                                <th>KATEGORI</th>
                                <th>JUDUL PENGADUAN</th>
                                <th>STATUS</th>
                                <th style="text-align:center;">TANGGAL</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengaduan as $item)
                                <tr>
                                    <td class="report-number">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $item->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td style="font-weight:700; color:#35394b;">
                                        {{ $item->judul }}
                                    </td>

                                    <td>
                                        <span class="report-status
                                            @if ($item->status === 'Menunggu') report-status-menunggu
                                            @elseif ($item->status === 'Diproses') report-status-diproses
                                            @elseif ($item->status === 'Selesai') report-status-selesai
                                            @elseif ($item->status === 'Ditolak') report-status-ditolak
                                            @endif">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    <td style="text-align:center;">
                                        {{ $item->created_at->format('d-m-Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="report-empty">
                                        Belum ada data pengaduan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

            <div class="report-footer">
                PENGADUAN MAHASISWA / REPORT CENTER
            </div>

        </div>
    </div>
</x-app-layout>
