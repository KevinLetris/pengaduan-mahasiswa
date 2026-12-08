<x-guest-layout>
    <div class="register-content">

        <div class="register-heading">
            <span class="register-eyebrow">CREATE YOUR ACCOUNT</span>
            <h1>Buat Akun</h1>
            <p>Daftarkan akun untuk mulai menggunakan sistem pengaduan.</p>
        </div>

        @if ($errors->any())
            <div class="register-error">
                Periksa kembali data yang Anda masukkan.
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="register-field">
                <label for="name">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    maxlength="255"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                >
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="register-field">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="255"
                    required
                    autocomplete="username"
                    placeholder="Masukkan alamat email"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="register-field">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="register-field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                >
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="register-button">
                Daftar Sekarang
                <span>&rarr;</span>
            </button>

            <div class="register-login">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>
        </form>
    </div>

    <style>
        .register-content {
            width: 100%;
            color: #252938;
        }

        .register-heading {
            margin-bottom: 25px;
        }

        .register-eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            color: #6869dc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .register-heading h1 {
            margin: 0 0 8px;
            color: #202333;
            font-size: 27px;
            font-weight: 800;
        }

        .register-heading p {
            margin: 0;
            color: #858a9a;
            font-size: 12px;
            line-height: 1.7;
        }

        .register-error {
            margin-bottom: 18px;
            padding: 12px 14px;
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd5da;
            border-radius: 9px;
            font-size: 12px;
        }

        .register-field {
            margin-bottom: 17px;
        }

        .register-field label {
            display: block;
            margin-bottom: 8px;
            color: #303447;
            font-size: 12px;
            font-weight: 700;
        }

        .register-field input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            color: #252938;
            background: #f8f9fc;
            border: 1px solid #e3e5ed;
            border-radius: 9px;
            outline: none;
            font-size: 13px;
            transition: .2s;
        }

        .register-field input:focus {
            background: #ffffff;
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.12);
        }

        .register-field input::placeholder {
            color: #a5a9b5;
        }

        .register-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            width: 100%;
            margin-top: 23px;
            padding: 14px;
            color: #ffffff;
            background: linear-gradient(110deg, #535fe0, #7772ed);
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .register-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(83,95,224,.25);
        }

        .register-button span {
            font-size: 18px;
        }

        .register-login {
            margin-top: 23px;
            color: #858a99;
            text-align: center;
            font-size: 11px;
        }

        .register-login a {
            color: #6264d9;
            font-weight: 700;
            text-decoration: none;
        }

        .register-login a:hover {
            text-decoration: underline;
        }
    </style>
</x-guest-layout>
