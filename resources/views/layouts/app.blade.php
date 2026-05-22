<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — CIDATA Stock</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Custom -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        :root {
            --cidata-blue: #00AEEF;
            --cidata-orange: #FF6A00;
            --cidata-dark: #333333;
            --cidata-black: #000000;
            --cidata-gray: #4a4a4a;
            --cidata-light-gray: #e9ecef;
            --cidata-bg: #f8fafc;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cidata-bg);
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: #FFFFFF;
            border-right: 1px solid var(--cidata-light-gray);
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        .sidebar .logo {
            margin-bottom: 32px;
        }

        .sidebar .logo h5 {
            font-weight: 700;
            background: linear-gradient(135deg, var(--cidata-blue), #0095d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0;
            font-size: 1.5rem;
        }

        .sidebar .logo small {
            color: var(--cidata-gray);
            font-size: 0.7rem;
        }

        /* Navigation */
        .nav-link {
            color: var(--cidata-dark);
            padding: 10px 14px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link i {
            width: 22px;
            font-size: 1.1rem;
            color: var(--cidata-gray);
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(0, 174, 239, 0.08);
            color: var(--cidata-blue);
        }

        .nav-link:hover i {
            color: var(--cidata-blue);
        }

        .nav-link.active {
            background: var(--cidata-blue);
            color: #FFFFFF !important;
        }

        .nav-link.active i {
            color: #FFFFFF;
        }

        /* Main content */
        .main {
            margin-left: 280px;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--cidata-light-gray);
            padding: 16px 24px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar h6 {
            font-weight: 600;
            color: var(--cidata-black);
            margin-bottom: 0;
        }

        .topbar input.form-control-sm {
            border-radius: 10px;
            border: 1.5px solid var(--cidata-light-gray);
            padding: 8px 12px;
            font-size: 0.85rem;
            width: 220px;
            transition: all 0.2s ease;
        }

        .topbar input.form-control-sm:focus {
            border-color: var(--cidata-blue);
            box-shadow: 0 0 0 3px rgba(0, 174, 239, 0.1);
            outline: none;
        }

        /* Bouton action rapide */
        .btn-primary {
            background: var(--cidata-blue);
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #0095d4;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 174, 239, 0.3);
        }

        /* User avatar */
        .user-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--cidata-blue), #0095d4);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
        }

        .user-info {
            flex: 1;
        }

        .user-info .user-name {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--cidata-black);
        }

        .user-info .user-role {
            font-size: 0.7rem;
            color: var(--cidata-gray);
        }

        .logout-btn {
            background: white;
            border: 1.5px solid var(--cidata-light-gray);
            border-radius: 10px;
            color: var(--cidata-gray);
            transition: all 0.2s ease;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-btn:hover {
            border-color: var(--cidata-orange);
            color: var(--cidata-orange);
            background: #FFF8F0;
        }

        /* Content */
        .content {
            padding: 24px;
        }

        /* Alertes */
        .alert-success {
            background: #E8F6EF;
            border-left: 4px solid #00AEEF;
            border-radius: 12px;
            color: #1e6f3f;
        }

        .alert-danger {
            background: #FFF5F5;
            border-left: 4px solid #FF6A00;
            border-radius: 12px;
            color: #c23d22;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1050;
                transition: transform 0.3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .topbar input.form-control-sm {
                width: 160px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="d-flex">

        {{-- SIDEBAR --}}
        <aside class="sidebar d-flex flex-column justify-content-between">

            <div>
                <div class="logo">
                    <h5>CIDATA</h5>
                    <small>Gestion de stock</small>
                </div>

                <nav class="nav flex-column gap-1">

                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Tableau de bord</span>
                    </a>

                    <a href="{{ route('products.index') }}"
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-boxes"></i>
                        <span>Equipements</span>
                    </a>

                    <a href="{{ route('movements.index') }}"
                        class="nav-link {{ request()->routeIs('movements.*') ? 'active' : '' }}">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Mouvements</span>
                    </a>

                    <a href="{{ route('categories.index') }}"
                        class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fas fa-folder-tree"></i>
                        <span>Catégories</span>
                    </a>

                    <a href="{{ route('suppliers.index') }}"
                        class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                        <i class="fas fa-truck"></i>
                        <span>Fournisseurs</span>
                    </a>

                    <a href="{{ route('reports.index') }}"
                        class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Rapports</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('users.index') }}"
                            class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Utilisateurs</span>
                        </a>
                    @endif

                    <a href="{{ route('notifications.index') }}"
                        class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}"
                        style="position: relative;">
                        <i class="fas fa-history"></i>
                        <span>Historique</span>
                        @if($notifCount > 0)
                            <span style="margin-left: auto; background: #FF6A00; color: white; border-radius: 20px; padding: 1px 7px; font-size: 0.65rem; font-weight: 700;">
                                {{ $notifCount > 9 ? '9+' : $notifCount }}
                            </span>
                        @endif
                    </a>

                </nav>
            </div>

            {{-- USER SECTION --}}
            <div class="d-flex align-items-center gap-2 mt-4 pt-3"
                style="border-top: 1px solid var(--cidata-light-gray);">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>

                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ auth()->user()->role_label }}</div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn" title="Déconnexion">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>

            </div>

        </aside>

        {{-- MAIN --}}
        <main class="main flex-grow-1">

            {{-- TOPBAR --}}
            <div class="topbar d-flex justify-content-between align-items-center">

                <h6>@yield('page-title', 'Dashboard')</h6>

                <div class="d-flex gap-2 align-items-center">

                    {{-- SEARCH --}}
                    <form action="{{ route('products.index') }}" method="GET">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute"
                                style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--cidata-gray);"></i>
                            <input type="text" name="search" class="form-control form-control-sm"
                                style="padding-left: 32px;" placeholder="Rechercher..."
                                value="{{ request('search') }}">
                        </div>
                    </form>

                    {{-- BOUTON NOTIFICATIONS --}}
                    <div style="position: relative;">
                        <button id="notifToggle" onclick="toggleNotifDropdown()"
                                style="position: relative; background: white; border: 1.5px solid #e9ecef; border-radius: 10px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; color: #4a4a4a; cursor: pointer; transition: all 0.2s ease;"
                                onmouseover="this.style.borderColor='#00AEEF';this.style.color='#00AEEF'"
                                onmouseout="this.style.borderColor='#e9ecef';this.style.color='#4a4a4a'">
                            <i class="fas fa-bell" style="font-size: 0.9rem;"></i>
                            @if($notifCount > 0)
                                <span id="notif-badge"
                                      style="position: absolute; top: -6px; right: -6px; background: #FF6A00; color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 0.6rem; font-weight: 700; display: flex; align-items: center; justify-content: center; border: 2px solid white; animation: pulse 2s infinite;">
                                    {{ $notifCount > 9 ? '9+' : $notifCount }}
                                </span>
                            @endif
                        </button>

                        {{-- DROPDOWN --}}
                        <div id="notifDropdown"
                             style="display: none; position: absolute; right: 0; top: 46px; width: 340px; background: white; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.12); z-index: 9999; overflow: hidden; border: 1px solid #f0f0f0;">

                            <div style="padding: 14px 18px; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-weight: 700; color: #000; font-size: 0.9rem;">
                                    <i class="fas fa-bell" style="color: #00AEEF; margin-right: 6px;"></i>Notifications
                                </span>
                                @if($notifCount > 0)
                                    <form method="POST" action="{{ route('notifications.markAllRead') }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" style="background: none; border: none; color: #00AEEF; font-size: 0.75rem; cursor: pointer; font-weight: 500; padding: 0;">
                                            Tout marquer lu
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div style="max-height: 320px; overflow-y: auto;">
                                @forelse($notifRecent as $notif)
                                    <div style="padding: 12px 18px; border-bottom: 1px solid #f8fafc; display: flex; gap: 12px; align-items: flex-start; background: {{ $notif->is_read ? 'white' : '#f0faff' }}; transition: background 0.2s;"
                                         onmouseover="this.style.background='#f8fafc'"
                                         onmouseout="this.style.background='{{ $notif->is_read ? 'white' : '#f0faff' }}'">
                                        <div style="width: 34px; height: 34px; border-radius: 10px; background: {{ $notif->action_color }}18; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="{{ $notif->action_icon }}" style="color: {{ $notif->action_color }}; font-size: 0.85rem;"></i>
                                        </div>
                                        <div style="flex: 1; min-width: 0;">
                                            <div style="font-size: 0.78rem; font-weight: 600; color: #000; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                {{ $notif->model_name }}
                                            </div>
                                            <div style="font-size: 0.72rem; color: #4a4a4a; margin-top: 2px; line-height: 1.3;">
                                                {{ Str::limit($notif->description, 60) }}
                                            </div>
                                            <div style="font-size: 0.68rem; color: #adb5bd; margin-top: 3px;">
                                                {{ $notif->user->name ?? 'Système' }} · {{ $notif->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div style="padding: 28px; text-align: center; color: #4a4a4a; font-size: 0.82rem;">
                                        <i class="fas fa-check-circle" style="font-size: 24px; color: #00AEEF; display: block; margin-bottom: 8px;"></i>
                                        Aucune notification récente
                                    </div>
                                @endforelse
                            </div>

                            <div style="padding: 10px 18px; border-top: 1px solid #f0f0f0; text-align: center;">
                                <a href="{{ route('notifications.index') }}"
                                   style="color: #00AEEF; font-size: 0.8rem; font-weight: 600; text-decoration: none;">
                                    Voir toutes les notifications →
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- ACTION RAPIDE --}}
                    <a href="{{ route('movements.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle" style="margin-right: 6px;"></i>
                        Mouvement
                    </a>

                    {{-- MENU TOGGLE MOBILE --}}
                    <button class="btn btn-light d-md-none" id="sidebarToggle"
                        style="border-radius: 10px; border: 1.5px solid var(--cidata-light-gray);">
                        <i class="fas fa-bars"></i>
                    </button>

                </div>

            </div>

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="alert alert-success m-3 mb-0">
                    <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger m-3 mb-0">
                    <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- CONTENT --}}
            <div class="content">
                @yield('content')
            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 768) {
                    if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                        sidebar.classList.remove('open');
                    }
                }
            });
        });

        // ── Notifications dropdown ──────────────────────────────
        function toggleNotifDropdown() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        // Fermer le dropdown si on clique ailleurs
        document.addEventListener('click', function(e) {
            const toggle = document.getElementById('notifToggle');
            const dropdown = document.getElementById('notifDropdown');
            if (toggle && dropdown && !toggle.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    </script>

    <style>
        @keyframes pulse {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>

    @stack('scripts')

</body>

</html>
