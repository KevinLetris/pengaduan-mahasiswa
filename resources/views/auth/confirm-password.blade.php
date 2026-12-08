<x-guest-layout>
    <div class="confirm-content">

        <div class="confirm-icon">
            <span>&#128274;</span>
        </div>

        <div class="confirm-heading">
            <span class="confirm-eyebrow">SECURITY VERIFICATION</span>
            <h1>Konfirmasi Password</h1>
            <p>
                Ini merupakan area aman sistem.
                Silakan masukkan password Anda untuk melanjutkan.
            </p>
        </div>

        @if ($errors->any())
            <div class="confirm-error">
                Password yang Anda masukkan tidak sesuai.
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="confirm-field">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autofocus
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
                >

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <button type="submit" class="confirm-button">
                Konfirmasi Password
                <span>&rarr;</span>
            </button>
        </form>
    </div>

    <style>
        .confirm-content {
            width: 100%;
            color: #252938;
        }

        .confirm-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin-bottom: 22px;
            color: #6869dc;
            background: #f0f0ff;
            border: 1px solid #e1e0ff;
            border-radius: 17px;
        }

        .confirm-icon span {
            font-size: 27px;
        }

        .confirm-heading {
            margin-bottom: 25px;
        }

        .confirm-eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            color: #6869dc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .confirm-heading h1 {
            margin: 0 0 10px;
            color: #202333;
            font-size: 25px;
            font-weight: 800;
        }

        .confirm-heading p {
            margin: 0;
            color: #858a9a;
            font-size: 12px;
            line-height: 1.8;
        }

        .confirm-error {
            margin-bottom: 18px;
            padding: 12px 14px;
            color: #b42335;
            background: #fff0f1;
            border: 1px solid #ffd5da;
            border-radius: 9px;
            font-size: 12px;
        }

        .confirm-field {
            margin-bottom: 22px;
        }

        .confirm-field label {
            display: block;
            margin-bottom: 9px;
            color: #303447;
            font-size: 12px;
            font-weight: 700;
        }

        .confirm-field input {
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

        .confirm-field input:focus {
            background: #ffffff;
            border-color: #7772ed;
            box-shadow: 0 0 0 3px rgba(119,114,237,.12);
        }

        .confirm-field input::placeholder {
            color: #a5a9b5;
        }

        .confirm-button {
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

        .confirm-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(83,95,224,.25);
        }

        .confirm-button span {
            font-size: 18px;
        }
    </style>
</x-guest-layout>
