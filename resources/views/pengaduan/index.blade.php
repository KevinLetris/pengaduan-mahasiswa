<x-app-layout>
    <style>
        .complaint-page {
            min-height: 100vh;
            padding: 35px;
            background: transparent;
            color: #252938;
        }

        .complaint-container {
            max-width: 1440px;
            margin: auto;
        }

        .complaint-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .complaint-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .complaint-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .complaint-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 12px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
            margin-top: 22px;
        }

        .complaint-alert {
            padding: 14px 17px;
            border-radius: 8px;
            margin-top: 18px;
            font-size: 13px;
        }

        .complaint-success {
            background: #e9f8ef;
            border: 1px solid #b9e8ca;
            color: #218451;
        }

        .complaint-error {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
        }

        .complaint-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            transition: .2s ease;
        }

        .complaint-button:hover {
            transform: translateY(-2px);
            filter: brightness(.94);
        }

        .button-create {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
            margin-top: 22px;
        }

        .button-search {
            background: #535fdf;
            color: white;
        }

        .button-reset {
            background: #e9eaf0;
            color: #50566a;
        }

        .button-detail {
            background: #e9efff;
            color: #4772ca;
        }

        .button-edit {
            background: #fff4df;
            color: #b78324;
        }

        .button-delete {
            background: #ffeded;
            color: #d34f5e;
        }

        .filter-heading {
            font-size: 16px;
            font-weight: 800;
            color: #252938;
            margin-bottom: 5px;
        }

        .filter-caption {
            color: #969baa;
            font-size: 10px;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-input {
            flex: 1;
            min-width: 220px;
        }

        .filter-input input,
        .filter-input select {
            width: 100%;
            height: 42px;
            border: 1px solid #e1e3eb;
            border-radius: 7px;
            padding: 0 12px;
            font-size: 12px;
            color: #35394b;
            background: #fafbfe;
            outline: none;
        }

        .filter-input input:focus,
        .filter-input select:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
        }

        .table-heading {
            font-size: 16px;
            font-weight: 800;
            color: #252938;
        }

        .table-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 18px;
        }

        .complaint-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .complaint-table thead {
            background: #f5f6fa;
        }

        .complaint-table th {
            color: #777d8e;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-align: left;
            padding: 15px 13px;
            border-bottom: 1px solid #e9eaf0;
        }

        .complaint-table td {
            padding: 15px 13px;
            border-bottom: 1px solid #f0f1f5;
            font-size: 12px;
            color: #50566a;
            vertical-align: middle;
        }

        .complaint-table tbody tr:hover {
            background: #fafaff;
        }

        .complaint-table tbody tr:last-child td {
            border-bottom: none;
        }

        .table-number {
            color: #999eac;
            font-weight: 700;
        }

        .table-name {
            color: #292e40;
            font-weight: 700;
        }

        .table-title {
            color: #393e52;
            font-weight: 600;
            max-width: 220px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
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

        .table-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .table-actions .complaint-button {
            padding: 8px 10px;
            font-size: 9px;
        }

        .empty-data {
            text-align: center;
            padding: 35px !important;
            color: #9297a7 !important;
        }

        .pagination-area {
            margin-top: 20px;
        }

        .pagination-area nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-area a,
        .pagination-area span {
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .complaint-page {
                padding: 22px 14px;
            }

            .complaint-title {
                font-size: 25px;
            }

            .complaint-panel {
                padding: 17px;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-input {
                width: 100%;
            }

            .filter-form .complaint-button {
                width: 100%;
            }
        }
    </style>

    <div class="complaint-page">
        <div class="complaint-container">

            <div class="complaint-eyebrow">MANAGEMENT SYSTEM / 02</div>

            <h1 class="complaint-title">Data Pengaduan Mahasiswa</h1>

            <p class="complaint-subtitle">
                Kelola, pantau, dan lihat perkembangan seluruh data pengaduan.
            </p>

            @if (session('success'))
                <div class="complaint-alert complaint-success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="complaint-alert complaint-error">
                    <strong>Terjadi kesalahan:</strong>
                    @foreach ($errors->all() as $error)
                        <p style="margin-top: 5px;">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (Auth::user()->role === 'mahasiswa')
                <a href="{{ route('pengaduan.create') }}"
                   class="complaint-button button-create">
                    + BUAT PENGADUAN
                </a>
            @endif

            <div class="complaint-panel">
                <h2 class="filter-heading">Pencarian dan Filter</h2>

                <p class="filter-caption">
                    CARI DATA BERDASARKAN KATA KUNCI ATAU STATUS
                </p>

                <form action="{{ route('pengaduan.index') }}" method="GET">
                    <div class="filter-form">

                        <div class="filter-input">
                            <input type="text"
                                   name="search"
                                   value="{{ $search ?? '' }}"
                                   placeholder="Cari judul, isi, pelapor, kategori...">
                        </div>

                        <div class="filter-input" style="max-width: 220px;">
                            <select name="status">
                                <option value="">Semua Status</option>

                                <option value="Menunggu" {{ ($status ?? '') == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="Diproses" {{ ($status ?? '') == 'Diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="Selesai" {{ ($status ?? '') == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                                <option value="Ditolak" {{ ($status ?? '') == 'Ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="complaint-button button-search">
                            CARI
                        </button>

                        <a href="{{ route('pengaduan.index') }}"
                           class="complaint-button button-reset">
                            RESET
                        </a>

                    </div>
                </form>
            </div>

            <div class="complaint-panel">
                <h2 class="table-heading">Daftar Pengaduan</h2>

                <p class="table-caption">
                    DATA PENGADUAN YANG TERCATAT DALAM SISTEM
                </p>

                <div style="overflow-x: auto;">
                    <table class="complaint-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>NAMA PELAPOR</th>
                                <th>KATEGORI</th>
                                <th>JUDUL</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengaduan as $item)
                                <tr>
                                    <td class="table-number">
                                        {{ $pengaduan->firstItem() + $loop->index }}
                                    </td>

                                    <td class="table-name">
                                        {{ $item->user->name }}
                                    </td>

                                    <td>
                                        {{ $item->kategori->nama_kategori }}
                                    </td>

                                    <td class="table-title">
                                        {{ $item->judul }}
                                    </td>

                                    <td>
                                        @if ($item->status === 'Menunggu')
                                            <span class="status-badge status-menunggu">MENUNGGU</span>
                                        @elseif ($item->status === 'Diproses')
                                            <span class="status-badge status-diproses">DIPROSES</span>
                                        @elseif ($item->status === 'Selesai')
                                            <span class="status-badge status-selesai">SELESAI</span>
                                        @elseif ($item->status === 'Ditolak')
                                            <span class="status-badge status-ditolak">DITOLAK</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="table-actions">

                                            <a href="{{ route('pengaduan.show', $item->id) }}"
                                               class="complaint-button button-detail">
                                                DETAIL
                                            </a>

                                            @if (
                                                Auth::user()->role === 'admin'
                                                || (
                                                    Auth::user()->role === 'mahasiswa'
                                                    && $item->user_id == Auth::id()
                                                    && $item->status === 'Menunggu'
                                                )
                                            )
                                                <a href="{{ route('pengaduan.edit', $item->id) }}"
                                                   class="complaint-button button-edit">
                                                    EDIT
                                                </a>
                                            @endif

                                            @if (Auth::user()->role === 'admin')
                                                <form action="{{ route('pengaduan.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="complaint-button button-delete">
                                                        HAPUS
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="empty-data">
                                        Belum ada data pengaduan yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-area">
                    {{ $pengaduan->links() }}
                </div>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / DATA MANAGEMENT
            </div>

        </div>
    </div>
</x-app-layout>
