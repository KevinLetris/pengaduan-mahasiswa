<x-app-layout>
    <style>
        .create-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .create-container {
            max-width: 900px;
            margin: auto;
        }

        .create-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .create-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .create-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .create-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .create-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .create-section-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .create-field {
            margin-bottom: 22px;
        }

        .create-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .create-required {
            color: #dc5364;
        }

        .create-input {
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

        .create-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .create-textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.7;
        }

        .create-hint {
            font-size: 10px;
            color: #969baa;
            margin-top: 7px;
        }

        .create-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .create-upload {
            border: 1px dashed #c9c9e5;
            border-radius: 9px;
            padding: 22px;
            background: #fafaff;
        }

        .create-upload input {
            width: 100%;
            color: #686e80;
            font-size: 12px;
        }

        .create-upload input::file-selector-button {
            background: #e9eaff;
            color: #535fdf;
            border: none;
            border-radius: 5px;
            padding: 9px 13px;
            margin-right: 12px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .create-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eff0f5;
        }

        .create-button {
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

        .create-button:hover {
            transform: translateY(-2px);
        }

        .create-submit {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .create-submit:hover {
            background: #414dcc;
        }

        .create-back {
            color: #555b6e;
            background: #e9eaf0;
        }

        .create-back:hover {
            background: #dfe1e9;
        }

        @media (max-width: 650px) {
            .create-page {
                padding: 22px 14px;
            }

            .create-title {
                font-size: 25px;
            }

            .create-panel {
                padding: 20px;
            }

            .create-actions {
                flex-direction: column;
            }

            .create-button {
                width: 100%;
            }
        }
    </style>

    <div class="create-page">
        <div class="create-container">

            <div class="create-eyebrow">COMPLAINT MANAGEMENT / 03</div>

            <h1 class="create-title">Buat Pengaduan</h1>

            <p class="create-subtitle">
                Sampaikan laporan atau keluhan Anda melalui formulir berikut.
            </p>

            <div class="create-panel">

                <h2 class="create-section-title">Formulir Pengaduan Mahasiswa</h2>

                <p class="create-section-caption">
                    LENGKAPI INFORMASI PENGADUAN DENGAN BENAR
                </p>

                <form action="{{ route('pengaduan.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="create-field">
                        <label for="kategori_pengaduan_id" class="create-label">
                            Kategori Pengaduan <span class="create-required">*</span>
                        </label>

                        <select name="kategori_pengaduan_id"
                                id="kategori_pengaduan_id"
                                required
                                class="create-input">

                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('kategori_pengaduan_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>

                        @error('kategori_pengaduan_id')
                            <p class="create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="judul" class="create-label">
                            Judul Pengaduan <span class="create-required">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               id="judul"
                               value="{{ old('judul') }}"
                               required
                               maxlength="255"
                               placeholder="Masukkan judul pengaduan"
                               class="create-input">

                        @error('judul')
                            <p class="create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="isi_pengaduan" class="create-label">
                            Isi Pengaduan <span class="create-required">*</span>
                        </label>

                        <textarea name="isi_pengaduan"
                                  id="isi_pengaduan"
                                  rows="6"
                                  required
                                  placeholder="Jelaskan pengaduan Anda secara lengkap..."
                                  class="create-input create-textarea">{{ old('isi_pengaduan') }}</textarea>

                        <p class="create-hint">
                            Tuliskan kronologi atau penjelasan masalah secara jelas dan terperinci.
                        </p>

                        @error('isi_pengaduan')
                            <p class="create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="foto" class="create-label">
                            Foto Bukti <span style="color: #969baa; font-weight: 400;">(Opsional)</span>
                        </label>

                        <div class="create-upload">
                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   accept="image/png,image/jpeg">
                            <p class="create-hint">
                                Format yang diperbolehkan: JPG, JPEG, dan PNG. Maksimal 2 MB.
                            </p>
                        </div>

                        @error('foto')
                            <p class="create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="create-actions">
                        <button type="submit" class="create-button create-submit">
                            KIRIM PENGADUAN
                        </button>

                        <a href="{{ route('pengaduan.index') }}"
                           class="create-button create-back">
                            KEMBALI
                        </a>
                    </div>

                </form>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / CREATE REPORT
            </div>

        </div>
    </div>
</x-app-layout>
