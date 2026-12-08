<x-app-layout>
    <style>
        .user-edit-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .user-edit-container {
            max-width: 850px;
            margin: auto;
        }

        .user-edit-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .user-edit-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .user-edit-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .user-edit-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .user-edit-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .user-edit-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .user-edit-field {
            margin-bottom: 21px;
        }

        .user-edit-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .user-edit-required {
            color: #dc5364;
        }

        .user-edit-input {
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

        .user-edit-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .user-edit-hint {
            color: #969baa;
            font-size: 10px;
            margin-top: 7px;
        }

        .user-edit-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .user-edit-alert {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .user-edit-password-note {
            background: #f0f1ff;
            border: 1px solid #dfe0ff;
            color: #5556a7;
            padding: 13px 15px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 22px;
        }

        .user-edit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eff0f5;
        }

        .user-edit-button {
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

        .user-edit-button:hover {
            transform: translateY(-2px);
        }

        .user-edit-submit {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .user-edit-submit:hover {
            background: #414dcc;
        }

        .user-edit-back {
            color: #555b6e;
            background: #e9eaf0;
        }

        .user-edit-back:hover {
            background: #dfe1e9;
        }

        @media (max-width: 650px) {
            .user-edit-page {
                padding: 22px 14px;
            }

            .user-edit-title {
                font-size: 25px;
            }

            .user-edit-panel {
                padding: 20px;
            }

            .user-edit-actions {
                flex-direction: column;
            }

            .user-edit-button {
                width: 100%;
            }
        }
    </style>

    <div class="user-edit-page">
        <div class="user-edit-container">

            <div class="user-edit-eyebrow">
                SYSTEM ADMINISTRATION / 11
            </div>

            <h1 class="user-edit-title">
                Edit Pengguna
            </h1>

            <p class="user-edit-subtitle">
                Perbarui informasi akun dan hak akses pengguna.
            </p>

            <div class="user-edit-panel">

                <h2 class="user-edit-section-title">
                    Formulir Edit Pengguna
                </h2>

                <p class="user-edit-caption">
                    PERUBAHAN INFORMASI AKUN
                </p>

                @if ($errors->any())
                    <div class="user-edit-alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 18px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pengguna.update', $pengguna->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="user-edit-field">
                        <label for="name" class="user-edit-label">
                            Nama Lengkap <span class="user-edit-required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $pengguna->name) }}"
                               maxlength="255"
                               required
                               autocomplete="name"
                               class="user-edit-input">

                        @error('name')
                            <p class="user-edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-edit-field">
                        <label for="email" class="user-edit-label">
                            Email <span class="user-edit-required">*</span>
                        </label>

                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $pengguna->email) }}"
                               maxlength="255"
                               required
                               autocomplete="email"
                               class="user-edit-input">

                        @error('email')
                            <p class="user-edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-edit-field">
                        <label for="role" class="user-edit-label">
                            Role Pengguna <span class="user-edit-required">*</span>
                        </label>

                        <select name="role"
                                id="role"
                                required
                                class="user-edit-input">

                            <option value="admin"
                                {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                            <option value="petugas"
                                {{ old('role', $pengguna->role) == 'petugas' ? 'selected' : '' }}>
                                Petugas
                            </option>

                            <option value="mahasiswa"
                                {{ old('role', $pengguna->role) == 'mahasiswa' ? 'selected' : '' }}>
                                Mahasiswa
                            </option>

                        </select>

                        @error('role')
                            <p class="user-edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-edit-password-note">
                        <strong>Informasi password:</strong>
                        Kosongkan kedua kolom password jika tidak ingin mengganti password pengguna.
                    </div>

                    <div class="user-edit-field">
                        <label for="password" class="user-edit-label">
                            Password Baru
                        </label>

                        <input type="password"
                               name="password"
                               id="password"
                               minlength="8"
                               autocomplete="new-password"
                               class="user-edit-input"
                               placeholder="Masukkan password baru">

                        <p class="user-edit-hint">
                            Minimal 8 karakter jika ingin mengganti password.
                        </p>

                        @error('password')
                            <p class="user-edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="user-edit-field">
                        <label for="password_confirmation" class="user-edit-label">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               minlength="8"
                               autocomplete="new-password"
                               class="user-edit-input"
                               placeholder="Ulangi password baru">
                    </div>

                    <div class="user-edit-actions">
                        <button type="submit"
                                class="user-edit-button user-edit-submit">
                            SIMPAN PERUBAHAN
                        </button>

                        <a href="{{ route('pengguna.index') }}"
                           class="user-edit-button user-edit-back">
                            KEMBALI
                        </a>
                    </div>

                </form>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / EDIT USER
            </div>

        </div>
    </div>
</x-app-layout>
