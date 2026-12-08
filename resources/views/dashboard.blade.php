<x-app-layout>
    <style>
        .dashboard-page {
            min-height: 100vh;
            padding: 35px;
            color: #252938;
            background: transparent;
        }

        .dashboard-container {
            max-width: 1440px;
            margin: auto;
        }

        .dashboard-eyebrow {
            color: #7772ed;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 10px;
        }

        .dashboard-title {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #191d2b;
        }

        .dashboard-subtitle {
            margin-top: 8px;
            color: #777d8e;
            font-size: 14px;
        }

        .dashboard-panel {
            background: white;
            border: 1px solid #e5e7ef;
            border-radius: 13px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(30,35,60,.035);
        }

        .welcome-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #202438, #303451 65%, #514e8b);
            color: white;
            margin-top: 30px;
        }

        .welcome-panel:after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            right: -55px;
            top: -115px;
            box-shadow: 0 0 0 25px rgba(255,255,255,.025),
                        0 0 0 55px rgba(255,255,255,.025);
        }

        .welcome-label {
            font-size: 10px;
            color: #aaa8ff;
            letter-spacing: 2px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .welcome-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .welcome-description {
            font-size: 13px;
            line-height: 1.8;
            color: #d0d2e0;
            max-width: 750px;
        }

        .section-heading {
            font-size: 17px;
            font-weight: 800;
            color: #252938;
            letter-spacing: -.3px;
        }

        .section-caption {
            color: #9297a7;
            font-size: 11px;
            margin-top: 5px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e6e8ef;
            border-radius: 12px;
            padding: 21px;
            position: relative;
            overflow: hidden;
            transition: .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(36,40,75,.08);
            border-color: #c9c8f5;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .stat-label {
            color: #858b9b;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 17px;
        }

        .stat-number {
            margin-top: 20px;
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -1px;
        }

        .stat-bottom {
            margin-top: 12px;
            font-size: 10px;
            color: #a0a4b0;
            letter-spacing: .3px;
        }

        .stat-total .stat-icon {
            background: #eeefff;
            color: #6563db;
        }

        .stat-total .stat-number {
            color: #5c5bd4;
        }

        .stat-wait .stat-icon {
            background: #fff5dc;
            color: #d59b27;
        }

        .stat-wait .stat-number {
            color: #c38b20;
        }

        .stat-process .stat-icon {
            background: #e9f1ff;
            color: #4b79d7;
        }

        .stat-process .stat-number {
            color: #4775d0;
        }

        .stat-done .stat-icon {
            background: #e4f7ed;
            color: #269a62;
        }

        .stat-done .stat-number {
            color: #269a62;
        }

        .stat-reject .stat-icon {
            background: #ffeded;
            color: #d85a68;
        }

        .stat-reject .stat-number {
            color: #d85a68;
        }

        .dashboard-action {
            margin-top: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .action-description {
            color: #8b90a0;
            font-size: 12px;
            margin-top: 6px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            text-decoration: none;
            transition: .2s ease;
        }

        .action-primary {
            background: #535fdf;
            color: white;
            box-shadow: 0 5px 13px rgba(83,95,223,.2);
        }

        .action-primary:hover {
            background: #414dcc;
            transform: translateY(-2px);
        }

        .action-secondary {
            background: #222638;
            color: white;
        }

        .action-secondary:hover {
            background: #393e58;
            transform: translateY(-2px);
        }

        .dashboard-footer {
            margin-top: 25px;
            text-align: right;
            color: #a0a4b0;
            font-size: 10px;
            letter-spacing: 1.5px;
        }

        @media (max-width: 1100px) {
            .stat-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .dashboard-page {
                padding: 22px 15px;
            }

            .dashboard-title {
                font-size: 26px;
            }

            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-number {
                font-size: 27px;
            }

            .dashboard-action {
                align-items: flex-start;
            }

            .action-buttons {
                width: 100%;
            }

            .action-button {
                flex: 1;
            }
        }
    </style>

    <div class="dashboard-page">
        <div class="dashboard-container">

            <div>
                <div class="dashboard-eyebrow">SYSTEM OVERVIEW / 01</div>

                <h1 class="dashboard-title">
                    Dashboard
                </h1>

                <p class="dashboard-subtitle">
                    Selamat datang kembali, {{ Auth::user()->name }}.
                    Berikut ringkasan aktivitas pengaduan.
                </p>
            </div>

            <div class="dashboard-panel welcome-panel">
                <div class="welcome-label">PENGADUAN MAHASISWA / PORTAL</div>

                @if (Auth::user()->role === 'admin')
                    <h2 class="welcome-title">Administrator Control Panel</h2>
                    <p class="welcome-description">
                        Anda memiliki akses untuk mengelola kategori,
                        memantau seluruh pengaduan, mengubah status,
                        memberikan tanggapan, dan mengelola pengguna.
                    </p>

                @elseif (Auth::user()->role === 'petugas')
                    <h2 class="welcome-title">Staff Management Panel</h2>
                    <p class="welcome-description">
                        Pantau seluruh pengaduan mahasiswa, perbarui
                        status laporan, dan berikan tanggapan untuk
                        membantu penyelesaian setiap pengaduan.
                    </p>

                @else
                    <h2 class="welcome-title">Student Service Portal</h2>
                    <p class="welcome-description">
                        Sampaikan pengaduan, pantau perkembangan laporan,
                        dan baca tanggapan dari petugas melalui satu
                        sistem terpadu.
                    </p>
                @endif
            </div>

            <div style="margin-top: 32px;">
                <div class="section-heading">Statistik Pengaduan</div>
                <div class="section-caption">
                    RINGKASAN DATA / STATUS PENGADUAN
                </div>

                <div class="stat-grid">

                    <div class="stat-card stat-total">
                        <div class="stat-top">
                            <span class="stat-label">Total Pengaduan</span>
                            <span class="stat-icon">▦</span>
                        </div>
                        <div class="stat-number">{{ $total }}</div>
                        <div class="stat-bottom">SELURUH PENGADUAN</div>
                    </div>

                    <div class="stat-card stat-wait">
                        <div class="stat-top">
                            <span class="stat-label">Menunggu</span>
                            <span class="stat-icon">◷</span>
                        </div>
                        <div class="stat-number">{{ $menunggu }}</div>
                        <div class="stat-bottom">MENUNGGU RESPONS</div>
                    </div>

                    <div class="stat-card stat-process">
                        <div class="stat-top">
                            <span class="stat-label">Diproses</span>
                            <span class="stat-icon">⟳</span>
                        </div>
                        <div class="stat-number">{{ $diproses }}</div>
                        <div class="stat-bottom">SEDANG DITANGANI</div>
                    </div>

                    <div class="stat-card stat-done">
                        <div class="stat-top">
                            <span class="stat-label">Selesai</span>
                            <span class="stat-icon">✓</span>
                        </div>
                        <div class="stat-number">{{ $selesai }}</div>
                        <div class="stat-bottom">TELAH DISELESAIKAN</div>
                    </div>

                    <div class="stat-card stat-reject">
                        <div class="stat-top">
                            <span class="stat-label">Ditolak</span>
                            <span class="stat-icon">×</span>
                        </div>
                        <div class="stat-number">{{ $ditolak }}</div>
                        <div class="stat-bottom">PENGADUAN DITOLAK</div>
                    </div>

                </div>
            </div>

            <div class="dashboard-panel dashboard-action">
                <div>
                    <div class="section-heading">Menu Pengaduan</div>
                    <p class="action-description">
                        Akses halaman pengaduan untuk melihat dan mengelola data.
                    </p>
                </div>

                <div class="action-buttons">
                    <a href="{{ route('pengaduan.index') }}"
                       class="action-button action-secondary">
                        LIHAT PENGADUAN
                    </a>

                    @if (Auth::user()->role === 'mahasiswa')
                        <a href="{{ route('pengaduan.create') }}"
                           class="action-button action-primary">
                            + BUAT PENGADUAN
                        </a>
                    @endif
                </div>
            </div>

            <div class="dashboard-footer">
                PENGADUAN MAHASISWA / SYSTEM DASHBOARD
            </div>

        </div>
    </div>
</x-app-layout>
