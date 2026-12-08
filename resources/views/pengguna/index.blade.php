<x-app-layout>
    <style>
        .users-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .users-container {
            max-width: 1250px;
            margin: auto;
        }

        .users-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .users-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .users-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .users-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .users-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .users-section-title {
            font-size: 16px;
            font-weight: 800;
            color: #252938;
        }

        .users-caption {
            color: #969baa;
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .users-add {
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

        .users-add:hover {
            background: #414dcc;
            transform: translateY(-2px);
        }

        .users-alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .users-success {
            background: #eaf8f0;
            border: 1px solid #c8ead5;
            color: #28784a;
        }

        .users-error {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
        }

        .users-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
            padding: 17px;
            background: #f7f8fc;
            border: 1px solid #eceef4;
            border-radius: 9px;
        }

        .users-input {
            min-width: 220px;
            flex: 1;
            padding: 11px 13px;
            border: 1px solid #e1e3eb;
            border-radius: 6px;
            background: white;
            color: #35394b;
            font-size: 12px;
            outline: none;
        }

        .users-select {
            min-width: 155px;
            padding: 11px 13px;
            border: 1px solid #e1e3eb;
            border-radius: 6px;
            background: white;
            color: #35394b;
            font-size: 12px;
            outline: none;
        }

        .users-input:focus,
        .users-select:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
        }

        .users-filter-button,
        .users-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 17px;
            border: none;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            text-decoration: none;
            transition: .2s ease;
        }

        .users-filter-button {
            background: #535fdf;
            color: white;
        }

        .users-filter-button:hover {
            background: #414dcc;
        }

        .users-reset {
            background: #e9eaf0;
            color: #555b6e;
        }

        .users-reset:hover {
            background: #dfe1e9;
        }

        .users-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .users-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .users-table thead {
            background: #f5f6fa;
        }

        .users-table th {
            padding: 15px 12px;
            text-align: left;
            color: #777d90;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            border-bottom: 1px solid #e9eaf0;
        }

        .users-table td {
            padding: 15px 12px;
            font-size: 12px;
            color: #555b6e;
            border-bottom: 1px solid #eff0f5;
            vertical-align: middle;
        }

        .users-table tbody tr:hover {
            background: #fafaff;
        }

        .users-number {
            color: #969baa;
            text-align: center;
            font-weight: 700;
        }

        .users-name {
            color: #292e40 !important;
            font-weight: 700;
        }

        .users-email {
            color: #777d90 !important;
        }

        .users-date {
            white-space: nowrap;
            text-align: center;
        }

        .users-role {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .6px;
        }

        .users-role-admin {
            background: #f0eaff;
            color: #7550c9;
        }

        .users-role-petugas {
            background: #e8efff;
            color: #4266c9;
        }

        .users-role-mahasiswa {
            background: #e6f7ed;
            color: #27834e;
        }

        .users-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .users-action {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .users-edit {
            background: #fff4df;
            color: #b8791b;
        }

        .users-edit:hover {
            background: #ffe8bd;
        }

        .users-delete {
            background: #fff0f0;
            color: #d34f5e;
        }

        .users-delete:hover {
            background: #ffdddd;
        }

        .users-empty {
            padding: 40px 15px !important;
            text-align: center;
            color: #969baa !important;
        }

        .users-pagination {
            margin-top: 22px;
        }

        .users-pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .users-pagination nav div:last-child {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .users-pagination span,
        .users-pagination a {
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .users-page {
                padding: 22px 14px;
            }

            .users-title {
                font-size: 25px;
            }

            .users-panel {
                padding: 18px;
            }

            .users-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .users-add {
                width: 100%;
            }

            .users-filter {
                flex-direction: column;
            }

            .users-input,
            .users-select,
            .users-filter-button,
            .users-reset {
                width: 100%;
                min-width: 0;
            }
        }
    </style>

    <div class="users-page">
        <div class="users-container">

            <div class="users-eyebrow">
                SYSTEM ADMINISTRATION / 09
            </div>

            <h1 class="users-title">
                Manajemen Pengguna
            </h1>

            <p class="users-subtitle">
                Kelola akun, informasi, dan hak akses pengguna sistem pengaduan mahasiswa.
            </p>

            <div class="users-panel">

                @if (session('success'))
                    <div class="users-alert users-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="users-alert users-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="users-alert users-error">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 18px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="users-toolbar">
                    <div>
                        <h2 class="users-section-title">
                            Daftar Pengguna
                        </h2>
                        <p class="users-caption">
                            INFORMASI AKUN DAN HAK AKSES
                        </p>
                    </div>

                    <a href="{{ route('pengguna.create') }}"
                       class="users-add">
                        + TAMBAH PENGGUNA
                    </a>
                </div>

                <form method="GET"
                      action="{{ route('pengguna.index') }}"
                      class="users-filter">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           maxlength="100"
                           placeholder="Cari nama atau email..."
                           class="users-input">

                    <select name="role" class="users-select">
                        <option value="">Semua Role</option>

                        <option value="admin"
                            {{ request('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="petugas"
                            {{ request('role') == 'petugas' ? 'selected' : '' }}>
                            Petugas
                        </option>

                        <option value="mahasiswa"
                            {{ request('role') == 'mahasiswa' ? 'selected' : '' }}>
                            Mahasiswa
                        </option>
                    </select>

                    <button type="submit" class="users-filter-button">
                        CARI
                    </button>

                    <a href="{{ route('pengguna.index') }}"
                       class="users-reset">
                        RESET
                    </a>

                </form>

                <div class="users-table-wrapper">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th style="width: 55px; text-align: center;">NO</th>
                                <th>NAMA</th>
                                <th>EMAIL</th>
                                <th style="text-align: center;">ROLE</th>
                                <th style="text-align: center;">TANGGAL DAFTAR</th>
                                <th style="text-align: center;">AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengguna as $item)
                                <tr>
                                    <td class="users-number">
                                        {{ $pengguna->firstItem() + $loop->index }}
                                    </td>

                                    <td class="users-name">
                                        {{ $item->name }}
                                    </td>

                                    <td class="users-email">
                                        {{ $item->email }}
                                    </td>

                                    <td style="text-align: center;">
                                        @if ($item->role === 'admin')
                                            <span class="users-role users-role-admin">
                                                ADMIN
                                            </span>
                                        @elseif ($item->role === 'petugas')
                                            <span class="users-role users-role-petugas">
                                                PETUGAS
                                            </span>
                                        @else
                                            <span class="users-role users-role-mahasiswa">
                                                MAHASISWA
                                            </span>
                                        @endif
                                    </td>

                                    <td class="users-date">
                                        {{ $item->created_at->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        <div class="users-actions">
                                            <a href="{{ route('pengguna.edit', $item->id) }}"
                                               class="users-action users-edit">
                                                EDIT
                                            </a>

                                            @if ($item->id !== Auth::id())
                                                <form action="{{ route('pengguna.destroy', $item->id) }}"
                                                      method="POST"
                                                      style="display: inline;"
                                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="users-action users-delete">
                                                        HAPUS
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="users-empty">
                                        Data pengguna belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="users-pagination">
                    {{ $pengguna->links() }}
                </div>

            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / USER MANAGEMENT
            </div>

        </div>
    </div>
</x-app-layout>
