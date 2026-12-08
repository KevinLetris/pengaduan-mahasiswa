<x-app-layout>
    <style>
        .user-create-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .user-create-container {
            max-width: 850px;
            margin: auto;
        }

        .user-create-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .user-create-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .user-create-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .user-create-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .user-create-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .user-create-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .user-create-field {
            margin-bottom: 21px;
        }

        .user-create-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .user-create-required {
            color: #dc5364;
        }

        .user-create-input {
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

        .user-create-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .user-create-hint {
            color: #969baa;
            font-size: 10px;
            margin-top: 7px;
        }

        .user-create-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .user-create-alert {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .user-create-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eff0f5;
        }

        .user-create-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 19px;
            border: none;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .user-create-button:hover {
            transform: translateY(-2px);
        }

        .user-create-submit {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .user-create-submit:hover {
            background: #414dcc;
        }

        .user-create-back {
            color: #555b6e;
            background: #e9eaf0;
        }

        .user-create-back:hover {
            background: #dfe1e9;
        }

        @media (max-width: 650px) {
            .user-create-page {
                padding: 22px 14px;
            }

            .user-create-title {
                font-size: 25px;
            }

            .user-create-panel {
                padding: 20px;
            }

            .user-create-actions {
                flex-direction: column;
            }

            .user-create-button {
                width: 100%;
            }
        }
    </style>

    <div class="user-create-page">
        <div class="user-create-container">

            <div class="user-create-eyebrow">
                SYSTEM ADMINISTRATION / 10
            </div>

            <h1 class="user-create-title">
                Tambah Pengguna
            </h1>

            <p class="user-create-subtitle">
                Buat akun baru dan tentukan hak akses pengguna dalam sistem.
            </p>

            <div class="user-create-panel">

                <h2 class="user-create-section-title">
                    Formulir Pengguna Baru
                </h2>

                <p class="user-create-caption">
                    INFORMASI AKUN DAN HAK AKSES
                </p>

                @if ($errors->any())
                    <div class="user-create-alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 18px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pengguna.store') }}" method="POST">
                    @csrf

                    <div class="user-create-field">
                        <label for="name" class="user-create-label">
                            Nama Lengkap <span class="user-create-required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               maxlength="255"
                               required
                               placeholder="Masukkan nama lengkap"
                               autocomplete="name"
                               class="user-create-input">

                        @error('name')
                            <p class="user-create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-create-field">
                        <label for="email" class="user-create-label">
                            Email <span class="user-create-required">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               maxlength="255"
                               required
                               placeholder="contoh@email.com"
                               autocomplete="email"
                               class="user-create-input">

                        @error('email')
                            <p class="user-create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-create-field">
                        <label for="password" class="user-create-label">
                            Password <span class="user-create-required">*</span>
                        </label>

                        <input type="password"
                               name="password"
                               id="password"
                               minlength="8"
                               required
                               autocomplete="new-password"
                               placeholder="Masukkan password"
                               class="user-create-input">

                        <p class="user-create-hint">
                            Password minimal 8 karakter.
                        </p>

                        @error('password')
                            <p class="user-create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-create-field">
                        <label for="password_confirmation" class="user-create-label">
                            Konfirmasi Password <span class="user-create-required">*</span>
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               minlength="8"
                               required
                               autocomplete="new-password"
                               placeholder="Ulangi password"
                               class="user-create-input">
                    </div>

                    <div class="user-create-field">
                        <label for="role" class="user-create-label">
                            Role Pengguna <span class="user-create-required">*</span>
                        </label>

                        <select name="role"
                                id="role"
                                required
                                class="user-create-input">

                            <option value="">-- Pilih Role --</option>

                            <option value="admin"
                                {{ old('role') == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="petugas"
                                {{ old('role') == 'petugas' ? 'selected' : '' }}>
                                Petugas
                            </option>

                            <option value="mahasiswa"
                                {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>
                                Mahasiswa
                            </option>

                        </select>

                        @error('role')
                            <p class="user-create-error">{{ $message }}</p>
                        @enderror

                        <p class="user-create-hint">
                            Pilih hak akses sesuai tanggung jawab pengguna.
                        </p>
                    </div>

                    <div class="user-create-actions">
                        <button type="submit"
                                class="user-create-button user-create-submit">
                            SIMPAN PENGGUNA
                        </button>

                        <a href="{{ route('pengguna.index') }}"
                           class="user-create-button user-create-back">
                            KEMBALI
                        </a>
                    </div>

                </form>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / CREATE USER
            </div>

        </div>
    </div>
</x-app-layout>
