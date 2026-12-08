<x-guest-layout>
    <div class="login-content">

        <div class="login-heading">
            <span class="login-eyebrow">STUDENT PORTAL</span>
            <h1>Selamat Datang</h1>
            <p>Silakan masuk untuk mengakses sistem pengaduan.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if ($errors->any())
            <div class="login-error">
                Email atau password tidak sesuai. Silakan periksa kembali.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="login-field">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan alamat email"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="login-field">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="login-options">
                <label for="remember_me" class="remember-label">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                    >
                    <span>Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit" class="login-button">
                Masuk ke Sistem
                <span>&rarr;</span>
            </button>

            @if (Route::has('register'))
                <div class="login-register">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            @endif
        </form>
    </div>

    <style>
        .login-content {
            width: 100%;
            color: #252938;
        }

        .login-heading {
            margin-bottom: 28px;
        }

        .login-eyebrow {
            display: inline-block;
            margin-bottom: 12px;
            color: #6869dc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .login-heading h1 {
            margin: 0 0 9px;
            color: #202333;
            font-size: 27px;
            font-weight: 800;
        }

        .login-heading p {
            margin: 0;
            color: #858a9a;
            font-size: 13px;
            line-height: 1.7;
        }

        .login-error {
            margin-bottom: 20px;
            padding: 12px 14px;
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd5da;
            border-radius: 9px;
            font-size: 12px;
        }

        .login-field {
            margin-bottom: 20px;
        }

        .login-field label {
            display: block;
            margin-bottom: 9px;
            color: #303447;
            font-size: 12px;
            font-weight: 700;
        }

        .login-field input {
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

        .login-field input:focus {
            background: #ffffff;
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.12);
        }

        .login-field input::placeholder {
            color: #a5a9b5;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 5px 0 24px;
            font-size: 11px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #686d7c;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: #6869dc;
        }

        .login-options a,
        .login-register a {
            color: #6264d9;
            font-weight: 700;
            text-decoration: none;
        }

        .login-options a:hover,
        .login-register a:hover {
            text-decoration: underline;
        }

        .login-button {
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

        .login-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(83,95,224,.25);
        }

        .login-button span {
            font-size: 18px;
        }

        .login-register {
            margin-top: 25px;
            color: #858a99;
            text-align: center;
            font-size: 11px;
        }
    </style>
</x-guest-layout>
