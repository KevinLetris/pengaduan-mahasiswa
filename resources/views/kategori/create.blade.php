<x-app-layout>
    <style>
        .category-create-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .category-create-container {
            max-width: 850px;
            margin: auto;
        }

        .category-create-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .category-create-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .category-create-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
        }

        .category-create-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .category-create-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
        }

        .category-create-caption {
            font-size: 10px;
            color: #969baa;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        .category-create-field {
            margin-bottom: 22px;
        }

        .category-create-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #41465a;
            margin-bottom: 9px;
        }

        .category-create-required {
            color: #dc5364;
        }

        .category-create-input {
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

        .category-create-input:focus {
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.1);
            background: white;
        }

        .category-create-textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        .category-create-error {
            color: #d34f5e;
            font-size: 11px;
            margin-top: 7px;
        }

        .category-create-alert {
            background: #fff0f0;
            border: 1px solid #f3c5c5;
            color: #c34350;
            padding: 14px 17px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .category-create-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eff0f5;
        }

        .category-create-button {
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

        .category-create-button:hover {
            transform: translateY(-2px);
        }

        .category-create-submit {
            color: white;
            background: #535fdf;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .category-create-submit:hover {
            background: #414dcc;
        }

        .category-create-back {
            color: #555b6e;
            background: #e9eaf0;
        }

        .category-create-back:hover {
            background: #dfe1e9;
        }

        @media (max-width: 650px) {
            .category-create-page {
                padding: 22px 14px;
            }

            .category-create-title {
                font-size: 25px;
            }

            .category-create-panel {
                padding: 20px;
            }

            .category-create-actions {
                flex-direction: column;
            }

            .category-create-button {
                width: 100%;
            }
        }
    </style>

    <div class="category-create-page">
        <div class="category-create-container">

            <div class="category-create-eyebrow">
                COMPLAINT MANAGEMENT / 07
            </div>

            <h1 class="category-create-title">
                Tambah Kategori
            </h1>

            <p class="category-create-subtitle">
                Tambahkan kategori baru untuk pengelompokan pengaduan mahasiswa.
            </p>

            <div class="category-create-panel">

                <h2 class="category-create-section-title">
                    Formulir Kategori
                </h2>

                <p class="category-create-caption">
                    INFORMASI KATEGORI BARU
                </p>

                @if ($errors->any())
                    <div class="category-create-alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="padding-left: 18px; margin-top: 7px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kategori.store') }}" method="POST">
                    @csrf

                    <div class="category-create-field">
                        <label for="nama_kategori" class="category-create-label">
                            Nama Kategori <span class="category-create-required">*</span>
                        </label>

                        <input type="text"
                               name="nama_kategori"
                               id="nama_kategori"
                               value="{{ old('nama_kategori') }}"
                               maxlength="100"
                               required
                               placeholder="Masukkan nama kategori"
                               class="category-create-input">

                        @error('nama_kategori')
                            <p class="category-create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="category-create-field">
                        <label for="deskripsi" class="category-create-label">
                            Deskripsi
                        </label>

                        <textarea name="deskripsi"
                                  id="deskripsi"
                                  rows="5"
                                  placeholder="Masukkan deskripsi kategori (opsional)"
                                  class="category-create-input category-create-textarea">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <p class="category-create-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="category-create-actions">
                        <button type="submit"
                                class="category-create-button category-create-submit">
                            SIMPAN KATEGORI
                        </button>

                        <a href="{{ route('kategori.index') }}"
                           class="category-create-button category-create-back">
                            KEMBALI
                        </a>
                    </div>

                </form>
            </div>

            <div style="margin-top: 22px; text-align: right; color: #a0a4b0; font-size: 10px; letter-spacing: 1.5px;">
                PENGADUAN MAHASISWA / CREATE CATEGORY
            </div>

        </div>
    </div>
</x-app-layout>
