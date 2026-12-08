<x-app-layout>
    <style>
        .category-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .category-container {
            max-width: 1200px;
            margin: auto;
        }

        .category-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .category-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .category-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .category-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .category-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .category-section-title {
            font-size: 16px;
            font-weight: 800;
            color: #252938;
        }

        .category-section-caption {
            color: #969baa;
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .category-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 17px;
            border-radius: 7px;
            background: #535fdf;
            color: white;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-decoration: none;
            transition: .2s ease;
        }

        .category-add:hover {
            background: #414dcc;
            transform: translateY(-2px);
        }

        .category-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .category-success {
            background: #eaf8f0;
            border: 1px solid #c8ead5;
            color: #28784a;
        }

        .category-error {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
        }

        .category-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .category-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .category-table thead {
            background: #f5f6fa;
        }

        .category-table th {
            padding: 15px 13px;
            text-align: left;
            color: #777d90;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            border-bottom: 1px solid #e9eaf0;
        }

        .category-table td {
            padding: 16px 13px;
            font-size: 12px;
            color: #555b6e;
            border-bottom: 1px solid #eff0f5;
            vertical-align: middle;
        }

        .category-table tbody tr:hover {
            background: #fafaff;
        }

        .category-number {
            color: #969baa;
            font-weight: 700;
        }

        .category-name {
            color: #292e40;
            font-weight: 700;
        }

        .category-description {
            max-width: 400px;
            line-height: 1.6;
        }

        .category-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .category-action {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 5px;
            border: none;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .category-edit {
            background: #fff4df;
            color: #b8791b;
        }

        .category-edit:hover {
            background: #ffe8bd;
        }

        .category-delete {
            background: #fff0f0;
            color: #d34f5e;
        }

        .category-delete:hover {
            background: #ffdddd;
        }

        .category-empty {
            text-align: center;
            padding: 40px 15px !important;
            color: #969baa !important;
        }

        @media (max-width: 650px) {
            .category-page {
                padding: 22px 14px;
            }

            .category-title {
                font-size: 25px;
            }

            .category-panel {
                padding: 18px;
            }

            .category-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .category-add {
                width: 100%;
            }
        }
    </style>

    <div class="category-page">
        <div class="category-container">

            <div class="category-eyebrow">COMPLAINT MANAGEMENT / 06</div>

            <h1 class="category-title">Kategori Pengaduan</h1>

            <p class="category-subtitle">
                Kelola kategori untuk mengelompokkan laporan pengaduan mahasiswa.
            </p>

            <div class="category-panel">

                @if (session('success'))
                    <div class="category-alert category-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="category-alert category-error">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 18px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="category-toolbar">
                    <div>
                        <h2 class="category-section-title">Daftar Kategori</h2>
                        <p class="category-section-caption">
                            INFORMASI KATEGORI PENGADUAN
                        </p>
                    </div>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('kategori.create') }}"
                           class="category-add">
                            + TAMBAH KATEGORI
                        </a>
                    @endif
                </div>

                <div class="category-table-wrapper">
                    <table class="category-table">
                        <thead>
                            <tr>
                                <th style="width: 65px;">NO</th>
                                <th>NAMA KATEGORI</th>
                                <th>DESKRIPSI</th>

                                @if (Auth::user()->role === 'admin')
                                    <th style="width: 160px;">AKSI</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($kategori as $item)
                                <tr>
                                    <td class="category-number">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="category-name">
                                        {{ $item->nama_kategori }}
                                    </td>

                                    <td class="category-description">
                                        {{ $item->deskripsi ?: '-' }}
                                    </td>

                                    @if (Auth::user()->role === 'admin')
                                        <td>
                                            <div class="category-actions">
                                                <a href="{{ route('kategori.edit', $item->id) }}"
                                                   class="category-action category-edit">
                                                    EDIT
                                                </a>

                                                <form action="{{ route('kategori.destroy', $item->id) }}"
                                                      method="POST"
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                                            class="category-action category-delete">
                                                        DELETE
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->role === 'admin' ? 4 : 3 }}"
                                        class="category-empty">
                                        Belum ada kategori pengaduan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / CATEGORY MANAGEMENT
            </div>

        </div>
    </div>
</x-app-layout>
