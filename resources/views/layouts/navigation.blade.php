<nav x-data="{ open: false }" class="gryph-nav">
    <style>
        .gryph-nav {
            background: #171923;
            border-bottom: 1px solid rgba(255,255,255,.08);
            color: #fff;
            position: relative;
            z-index: 50;
        }

        .gryph-nav .nav-inner {
            max-width: 1440px;
            margin: auto;
            padding: 0 30px;
        }

        .gryph-nav .nav-brand {
            color: #fff;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-decoration: none;
            white-space: nowrap;
        }

        .gryph-nav .nav-brand span {
            color: #8580ff;
        }

        .gryph-nav .nav-menu {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-left: 35px;
        }

        .gryph-nav .nav-item {
            display: inline-flex;
            align-items: center;
            padding: 10px 13px;
            color: #aeb2c3;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 7px;
            transition: .2s ease;
        }

        .gryph-nav .nav-item:hover {
            color: white;
            background: rgba(255,255,255,.07);
        }

        .gryph-nav .nav-item.active {
            color: white;
            background: linear-gradient(110deg, #535fe0, #7772ed);
            box-shadow: 0 4px 15px rgba(91,95,225,.25);
        }

        .gryph-nav .user-button {
            background: #222634;
            border: 1px solid #34394a;
            color: #fff;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
        }

        .gryph-nav .user-button:hover {
            border-color: #7772ed;
        }

        .gryph-nav .mobile-menu {
            background: #1d2130;
            border-top: 1px solid #34394a;
        }

        .gryph-nav .mobile-item {
            display: block;
            padding: 12px 20px;
            color: #c4c7d3;
            font-size: 13px;
            text-decoration: none;
        }

        .gryph-nav .mobile-item:hover,
        .gryph-nav .mobile-item.active {
            color: white;
            background: rgba(119,114,237,.2);
        }

        .gryph-nav .dropdown-content {
            background: #222634;
            border: 1px solid #34394a;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,.3);
        }

        .gryph-nav .dropdown-content a {
            color: #d7d9e2 !important;
        }

        .gryph-nav .dropdown-content a:hover {
            background: #30364a !important;
            color: white !important;
        }

        @media (max-width: 640px) {
            .gryph-nav .nav-inner {
                padding: 0 16px;
            }

            .gryph-nav .nav-brand {
                font-size: 15px;
            }
        }
    </style>

    <div class="nav-inner">
        <div class="flex justify-between h-20">

            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="nav-brand">
                    PENGADUAN<span>.</span>
                </a>

                <div class="hidden sm:flex nav-menu">
                    <a href="{{ route('dashboard') }}"
                       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('pengaduan.index') }}"
                       class="nav-item {{ request()->routeIs('pengaduan.*') ? 'active' : '' }}">
                        Pengaduan
                    </a>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('kategori.index') }}"
                           class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            Kategori
                        </a>

                        <a href="{{ route('laporan.index') }}"
                           class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            Laporan
                        </a>

                        <a href="{{ route('pengguna.index') }}"
                           class="nav-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                            Pengguna
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="user-button inline-flex items-center gap-2">
                            <span>{{ Auth::user()->name }}</span>

                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="dropdown-content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="p-2 rounded-lg text-gray-300 hover:bg-gray-700">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>

                        <path :class="{'hidden': !open, 'inline-flex': open}"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open"
         x-transition
         class="mobile-menu sm:hidden">

        <div class="py-2">
            <a href="{{ route('dashboard') }}"
               class="mobile-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('pengaduan.index') }}"
               class="mobile-item {{ request()->routeIs('pengaduan.*') ? 'active' : '' }}">
                Pengaduan
            </a>

            @if (Auth::user()->role === 'admin')
                <a href="{{ route('kategori.index') }}"
                   class="mobile-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    Kategori Pengaduan
                </a>

                <a href="{{ route('laporan.index') }}"
                   class="mobile-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    Laporan
                </a>

                <a href="{{ route('pengguna.index') }}"
                   class="mobile-item {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                    Manajemen Pengguna
                </a>
            @endif
        </div>

        <div class="border-t border-gray-700 py-3 px-5">
            <div class="text-white font-semibold text-sm">
                {{ Auth::user()->name }}
            </div>

            <div class="text-gray-400 text-xs mt-1">
                {{ Auth::user()->email }}
            </div>

            <div class="text-indigo-300 text-xs mt-2">
                ROLE / {{ strtoupper(Auth::user()->role) }}
            </div>

            <div class="mt-3">
                <a href="{{ route('profile.edit') }}" class="mobile-item">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="mobile-item w-full text-left">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
