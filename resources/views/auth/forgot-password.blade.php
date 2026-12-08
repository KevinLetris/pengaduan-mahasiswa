<x-guest-layout>
    <div class="forgot-content">

        <div class="forgot-heading">
            <span class="forgot-eyebrow">ACCOUNT RECOVERY</span>
            <h1>Lupa Password?</h1>
            <p>
                Jangan khawatir. Masukkan alamat email akun Anda.
                Kami akan mengirimkan tautan untuk mengatur ulang password.
            </p>
        </div>

        <x-auth-session-status class="forgot-status mb-4" :status="session('status')" />

        @if ($errors->any())
            <div class="forgot-error">
                Periksa kembali alamat email yang Anda masukkan.
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="forgot-field">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    maxlength="255"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan alamat email"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <button type="submit" class="forgot-button">
                Kirim Tautan Reset
                <span>&rarr;</span>
            </button>

            <div class="forgot-login">
                Ingat password Anda?
                <a href="{{ route('login') }}">Kembali ke login</a>
            </div>
        </form>
    </div>

    <style>
        .forgot-content {
            width: 100%;
            color: #252938;
        }

        .forgot-heading {
            margin-bottom: 27px;
        }

        .forgot-eyebrow {
            display: inline-block;
            margin-bottom: 11px;
            color: #6869dc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .forgot-heading h1 {
            margin: 0 0 10px;
            color: #202333;
            font-size: 26px;
            font-weight: 800;
        }

        .forgot-heading p {
            margin: 0;
            color: #858a9a;
            font-size: 12px;
            line-height: 1.8;
        }

        .forgot-error {
            margin-bottom: 18px;
            padding: 12px 14px;
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd5da;
            border-radius: 9px;
            font-size: 12px;
        }

        .forgot-field {
            margin-bottom: 20px;
        }

        .forgot-field label {
            display: block;
            margin-bottom: 9px;
            color: #303447;
            font-size: 12px;
            font-weight: 700;
        }

        .forgot-field input {
            width: 100%;
            box-sizing: border-box;
            padding: 13px 14px;
            color: #252938;
            background: #f8f9fc;
            border: 1px solid #e3e5ed;
            border-radius: 9px;
            outline: none;
            font-size: 13px;
            transition: .2s;
        }

        .forgot-field input:focus {
            background: #ffffff;
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.12);
        }

        .forgot-field input::placeholder {
            color: #a5a9b5;
        }

        .forgot-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            width: 100%;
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

        .forgot-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(83,95,224,.25);
        }

        .forgot-button span {
            font-size: 18px;
        }

        .forgot-login {
            margin-top: 24px;
            color: #858a99;
            text-align: center;
            font-size: 11px;
        }

        .forgot-login a {
            color: #6264d9;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-login a:hover {
            text-decoration: underline;
        }

        .forgot-status {
            color: #16834a;
            font-size: 12px;
        }
    </style>
</x-guest-layout>
