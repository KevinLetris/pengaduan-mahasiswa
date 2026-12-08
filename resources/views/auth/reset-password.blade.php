<x-guest-layout>
    <div class="reset-content">

        <div class="reset-heading">
            <span class="reset-eyebrow">ACCOUNT RECOVERY</span>
            <h1>Atur Ulang Password</h1>
            <p>Buat password baru untuk mengamankan akun Anda.</p>
        </div>

        @if ($errors->any())
            <div class="reset-error">
                Periksa kembali data yang Anda masukkan.
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="reset-field">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    maxlength="255"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan alamat email"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="reset-field">
                <label for="password">Password Baru</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    placeholder="Masukkan password baru"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="reset-field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                >
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="reset-button">
                Simpan Password Baru
                <span>&rarr;</span>
            </button>

            <div class="reset-login">
                <a href="{{ route('login') }}">Kembali ke halaman login</a>
            </div>
        </form>
    </div>

    <style>
        .reset-content {
            width: 100%;
            color: #252938;
        }

        .reset-heading {
            margin-bottom: 25px;
        }

        .reset-eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            color: #6869dc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .reset-heading h1 {
            margin: 0 0 9px;
            color: #202333;
            font-size: 25px;
            font-weight: 800;
        }

        .reset-heading p {
            margin: 0;
            color: #858a9a;
            font-size: 12px;
            line-height: 1.7;
        }

        .reset-error {
            margin-bottom: 18px;
            padding: 12px 14px;
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd5da;
            border-radius: 9px;
            font-size: 12px;
        }

        .reset-field {
            margin-bottom: 18px;
        }

        .reset-field label {
            display: block;
            margin-bottom: 8px;
            color: #303447;
            font-size: 12px;
            font-weight: 700;
        }

        .reset-field input {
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

        .reset-field input:focus {
            background: #ffffff;
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.12);
        }

        .reset-field input::placeholder {
            color: #a5a9b5;
        }

        .reset-button {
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

        .reset-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(83,95,224,.25);
        }

        .reset-button span {
            font-size: 18px;
        }

        .reset-login {
            margin-top: 23px;
            text-align: center;
            font-size: 11px;
        }

        .reset-login a {
            color: #6264d9;
            font-weight: 700;
            text-decoration: none;
        }

        .reset-login a:hover {
            text-decoration: underline;
        }
    </style>
</x-guest-layout>
