<x-guest-layout>
    <div class="verify-content">

        <div class="verify-icon">
            <span>&#9993;</span>
        </div>

        <div class="verify-heading">
            <span class="verify-eyebrow">EMAIL VERIFICATION</span>
            <h1>Verifikasi Email</h1>
            <p>
                Terima kasih sudah mendaftar. Sebelum menggunakan sistem,
                silakan verifikasi alamat email Anda melalui tautan yang telah kami kirimkan.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="verify-success">
                Tautan verifikasi baru berhasil dikirim ke alamat email Anda.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="verify-button">
                Kirim Ulang Email Verifikasi
                <span>&rarr;</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="verify-logout">
            @csrf

            <button type="submit">
                Keluar dari Akun
            </button>
        </form>

    </div>

    <style>
        .verify-content {
            width: 100%;
            color: #252938;
            text-align: center;
        }

        .verify-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 22px;
            color: #6869dc;
            background: #f0f0ff;
            border: 1px solid #e1e0ff;
            border-radius: 18px;
        }

        .verify-icon span {
            font-size: 30px;
        }

        .verify-heading {
            margin-bottom: 25px;
        }

        .verify-eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            color: #6869dc;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .verify-heading h1 {
            margin: 0 0 12px;
            color: #202333;
            font-size: 25px;
            font-weight: 800;
        }

        .verify-heading p {
            margin: 0;
            color: #858a9a;
            font-size: 12px;
            line-height: 1.8;
        }

        .verify-success {
            margin-bottom: 20px;
            padding: 13px;
            color: #16834a;
            background: #edfff5;
            border: 1px solid #c8f1d9;
            border-radius: 9px;
            font-size: 12px;
            line-height: 1.6;
        }

        .verify-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            color: #ffffff;
            background: linear-gradient(110deg, #535fe0, #7772ed);
            border: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .verify-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(83,95,224,.25);
        }

        .verify-button span {
            font-size: 18px;
        }

        .verify-logout {
            margin-top: 20px;
        }

        .verify-logout button {
            color: #858a99;
            background: transparent;
            border: none;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .verify-logout button:hover {
            color: #6264d9;
            text-decoration: underline;
        }
    </style>
</x-guest-layout>
