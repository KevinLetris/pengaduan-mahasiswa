<x-app-layout>
    <style>
        .edit-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .edit-container {
            max-width: 900px;
            margin: auto;
        }

        .edit-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .edit-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .edit-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .edit-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .edit-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .edit-section-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .edit-field {
            margin-bottom: 22px;
        }

        .edit-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .edit-required {
            color: #dc5364;
        }

        .edit-input {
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

        .edit-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .edit-textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.7;
        }

        .edit-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .edit-hint {
            color: #969baa;
            font-size: 10px;
            margin-top: 7px;
        }

        .edit-alert {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
            padding: 14px 17px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 12px;
        }

        .edit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eff0f5;
        }

        .edit-button {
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

        .edit-button:hover {
            transform: translateY(-2px);
        }

        .edit-submit {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .edit-submit:hover {
            background: #414dcc;
        }

        .edit-back {
            color: #555b6e;
            background: #e9eaf0;
        }

        .edit-back:hover {
            background: #dfe1e9;
        }

        @media (max-width: 650px) {
            .edit-page {
                padding: 22px 14px;
            }

            .edit-title {
                font-size: 25px;
            }

            .edit-panel {
                padding: 20px;
            }

            .edit-actions {
                flex-direction: column;
            }

            .edit-button {
                width: 100%;
            }
        }
    </style>

    <div class="edit-page">
        <div class="edit-container">

            <div class="edit-eyebrow">COMPLAINT MANAGEMENT / 05</div>

            <h1 class="edit-title">Edit Pengaduan</h1>

            <p class="edit-subtitle">
                Perbarui informasi pengaduan yang telah dibuat sebelumnya.
            </p>

            @if ($errors->any())
                <div class="edit-alert">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul style="padding-left: 18px; margin-top: 7px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="edit-panel">

                <h2 class="edit-section-title">Formulir Edit Pengaduan</h2>

                <p class="edit-section-caption">
                    PERBARUI INFORMASI PENGADUAN
                </p>

                <form action="{{ route('pengaduan.update', $pengaduan->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="edit-field">
                        <label for="kategori_pengaduan_id" class="edit-label">
                            Kategori Pengaduan <span class="edit-required">*</span>
                        </label>

                        <select name="kategori_pengaduan_id"
                                id="kategori_pengaduan_id"
                                required
                                class="edit-input">

                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('kategori_pengaduan_id', $pengaduan->kategori_pengaduan_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach

                        </select>

                        @error('kategori_pengaduan_id')
                            <p class="edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="judul" class="edit-label">
                            Judul Pengaduan <span class="edit-required">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               id="judul"
                               value="{{ old('judul', $pengaduan->judul) }}"
                               required
                               maxlength="255"
                               placeholder="Masukkan judul pengaduan"
                               class="edit-input">

                        @error('judul')
                            <p class="edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="isi_pengaduan" class="edit-label">
                            Isi Pengaduan <span class="edit-required">*</span>
                        </label>

                        <textarea name="isi_pengaduan"
                                  id="isi_pengaduan"
                                  rows="6"
                                  required
                                  placeholder="Jelaskan pengaduan Anda secara lengkap..."
                                  class="edit-input edit-textarea">{{ old('isi_pengaduan', $pengaduan->isi_pengaduan) }}</textarea>

                        <p class="edit-hint">
                            Pastikan informasi yang diperbarui sudah benar.
                        </p>

                        @error('isi_pengaduan')
                            <p class="edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="edit-actions">
                        <button type="submit" class="edit-button edit-submit">
                            UPDATE PENGADUAN
                        </button>

                        <a href="{{ route('pengaduan.index') }}"
                           class="edit-button edit-back">
                            KEMBALI
                        </a>
                    </div>

                </form>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / EDIT REPORT
            </div>

        </div>
    </div>
</x-app-layout>
