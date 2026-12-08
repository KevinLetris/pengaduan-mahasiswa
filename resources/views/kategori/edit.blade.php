<x-app-layout>
    <style>
        .category-edit-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .category-edit-container {
            max-width: 850px;
            margin: auto;
        }

        .category-edit-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .category-edit-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .category-edit-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .category-edit-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .category-edit-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .category-edit-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .category-edit-field {
            margin-bottom: 22px;
        }

        .category-edit-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .category-edit-required {
            color: #dc5364;
        }

        .category-edit-input {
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

        .category-edit-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .category-edit-textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        .category-edit-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .category-edit-alert {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .category-edit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eff0f5;
        }

        .category-edit-button {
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

        .category-edit-button:hover {
            transform: translateY(-2px);
        }

        .category-edit-submit {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .category-edit-submit:hover {
            background: #414dcc;
        }

        .category-edit-back {
            color: #555b6e;
            background: #e9eaf0;
        }

        .category-edit-back:hover {
            background: #dfe1e9;
        }

        @media (max-width: 650px) {
            .category-edit-page {
                padding: 22px 14px;
            }

            .category-edit-title {
                font-size: 25px;
            }

            .category-edit-panel {
                padding: 20px;
            }

            .category-edit-actions {
                flex-direction: column;
            }

            .category-edit-button {
                width: 100%;
            }
        }
    </style>

    <div class="category-edit-page">
        <div class="category-edit-container">

            <div class="category-edit-eyebrow">
                COMPLAINT MANAGEMENT / 08
            </div>

            <h1 class="category-edit-title">
                Edit Kategori
            </h1>

            <p class="category-edit-subtitle">
                Perbarui informasi kategori pengaduan yang sudah tersedia.
            </p>

            <div class="category-edit-panel">

                <h2 class="category-edit-section-title">
                    Formulir Edit Kategori
                </h2>

                <p class="category-edit-caption">
                    PERBARUI INFORMASI KATEGORI
                </p>

                @if ($errors->any())
                    <div class="category-edit-alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 18px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kategori.update', $kategori->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="category-edit-field">
                        <label for="nama_kategori" class="category-edit-label">
                            Nama Kategori <span class="category-edit-required">*</span>
                        </label>

                        <input type="text"
                               name="nama_kategori"
                               id="nama_kategori"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               maxlength="100"
                               required
                               placeholder="Masukkan nama kategori"
                               class="category-edit-input">

                        @error('nama_kategori')
                            <p class="category-edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="category-edit-field">
                        <label for="deskripsi" class="category-edit-label">
                            Deskripsi
                        </label>

                        <textarea name="deskripsi"
                                  id="deskripsi"
                                  rows="5"
                                  placeholder="Masukkan deskripsi kategori (opsional)"
                                  class="category-edit-input category-edit-textarea">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <p class="category-edit-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="category-edit-actions">
                        <button type="submit"
                                class="category-edit-button category-edit-submit">
                            UPDATE KATEGORI
                        </button>

                        <a href="{{ route('kategori.index') }}"
                           class="category-edit-button category-edit-back">
                            KEMBALI
                        </a>
                    </div>

                </form>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / EDIT CATEGORY
            </div>

        </div>
    </div>
</x-app-layout>
