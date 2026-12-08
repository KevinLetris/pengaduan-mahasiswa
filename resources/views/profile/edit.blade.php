<x-app-layout>
    <style>
        .profile-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
        }

        .profile-container {
            max-width: 1100px;
            margin: auto;
        }

        .profile-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 9px;
        }

        .profile-title {
            color: #191d2b;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .profile-subtitle {
            color: #858b9b;
            font-size: 13px;
            margin-top: 7px;
            margin-bottom: 27px;
        }

        .profile-card {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 28px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .profile-card:last-child {
            border-color: #f0d9dd;
        }

        .profile-card-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 23px;
            padding-bottom: 18px;
            border-bottom: 1px solid #eff0f5;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: #efefff;
            color: #6665d9;
            font-size: 18px;
            font-weight: 800;
        }

        .profile-icon-danger {
            background: #fff0f1;
            color: #d05262;
        }

        .profile-card-title {
            color: #252938;
            font-size: 16px;
            font-weight: 800;
        }

        .profile-card-description {
            color: #969baa;
            font-size: 11px;
            margin-top: 4px;
        }

        .profile-card-content {
            max-width: 760px;
        }

        .profile-footer {
            text-align: right;
            color: #a0a4b0;
            font-size: 10px;
            letter-spacing: 1.5px;
            margin-top: 25px;
        }

        @media (max-width: 650px) {
            .profile-page {
                padding: 22px 14px;
            }

            .profile-title {
                font-size: 25px;
            }

            .profile-card {
                padding: 20px;
            }
        }
    </style>

    <div class="profile-page">
        <div class="profile-container">

            <div class="profile-eyebrow">
                ACCOUNT MANAGEMENT / 13
            </div>

            <h1 class="profile-title">
                Pengaturan Profil
            </h1>

            <p class="profile-subtitle">
                Kelola informasi pribadi, keamanan akun, dan pengaturan pengguna.
            </p>

            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-icon">
                        01
                    </div>

                    <div>
                        <h2 class="profile-card-title">
                            Informasi Profil
                        </h2>
                        <p class="profile-card-description">
                            Perbarui nama dan alamat email akun Anda.
                        </p>
                    </div>
                </div>

                <div class="profile-card-content">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-icon">
                        02
                    </div>

                    <div>
                        <h2 class="profile-card-title">
                            Keamanan Password
                        </h2>
                        <p class="profile-card-description">
                            Ubah password untuk menjaga keamanan akun.
                        </p>
                    </div>
                </div>

                <div class="profile-card-content">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-icon profile-icon-danger">
                        03
                    </div>

                    <div>
                        <h2 class="profile-card-title">
                            Hapus Akun
                        </h2>
                        <p class="profile-card-description">
                            Penghapusan akun dan data terkait secara permanen.
                        </p>
                    </div>
                </div>

                <div class="profile-card-content">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            <div class="profile-footer">
                PENGADUAN MAHASISWA / ACCOUNT CENTER
            </div>

        </div>
    </div>
</x-app-layout>
