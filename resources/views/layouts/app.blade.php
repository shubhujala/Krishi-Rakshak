<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Web-Based Advisory for Identification and Management of Insect Pest in Agricultural Crops - Helping farmers identify and manage crop pests effectively.">
    <title>@yield('title', 'Pest Advisory') | Krishi Rakshak</title>

    <!-- Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Noto+Sans+Devanagari:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-dark:   #1b5e20;
            --green-main:   #2e7d32;
            --green-light:  #4caf50;
            --green-pale:   #e8f5e9;
            --amber:        #ff8f00;
            --amber-light:  #fff8e1;
            --earth-bg:     #f9f3e3;
            --earth-card:   #fffdf7;
            --text-dark:    #1a1a1a;
            --text-muted:   #6b7280;
            --border-color: #d4c9a8;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', 'Noto Sans Devanagari', sans-serif;
            background-color: var(--earth-bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Navbar ────────────────────────────── */
        .navbar {
            background: linear-gradient(135deg, var(--green-dark) 0%, var(--green-main) 60%, #388e3c 100%);
            box-shadow: 0 2px 16px rgba(27,94,32,0.25);
            padding: 0.6rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.35rem;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand .brand-icon {
            font-size: 1.6rem;
        }

        .navbar .nav-link {
            color: rgba(255,255,255,0.88) !important;
            font-weight: 500;
            padding: 0.5rem 0.9rem;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            background: rgba(255,255,255,0.18);
            color: #fff !important;
        }

        .lang-switcher {
            display: flex;
            align-items: center;
            gap: 2px;
            background: rgba(255,255,255,0.12);
            border-radius: 8px;
            padding: 3px 6px;
        }

        .lang-switcher a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 3px 7px;
            border-radius: 5px;
            transition: background 0.2s, color 0.2s;
        }

        .lang-switcher a:hover,
        .lang-switcher a.active-lang {
            background: rgba(255,255,255,0.25);
            color: #fff;
        }

        .lang-switcher .sep {
            color: rgba(255,255,255,0.35);
            font-size: 0.7rem;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,0.4);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2c255%2c255%2c0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .btn-nav-cta {
            background: var(--amber);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.4rem 1rem;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-nav-cta:hover {
            background: #e65100;
            color: #fff;
            transform: translateY(-1px);
        }

        /* ── Cards ─────────────────────────────── */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 14px;
            background: var(--earth-card);
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(46,125,50,0.15);
        }

        .card-img-top {
            border-radius: 13px 13px 0 0;
            object-fit: cover;
            height: 180px;
        }

        /* ── Badges ─────────────────────────────── */
        .badge-severity-high   { background: #c62828; color: #fff; }
        .badge-severity-medium { background: #e65100; color: #fff; }
        .badge-severity-low    { background: var(--green-main); color: #fff; }

        .badge {
            border-radius: 6px;
            padding: 4px 10px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* ── Section Headers ────────────────────── */
        .section-title {
            position: relative;
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--green-dark);
            margin-bottom: 0.4rem;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: var(--green-light);
            border-radius: 2px;
            margin-top: 6px;
        }

        /* ── Buttons ────────────────────────────── */
        .btn-green {
            background: var(--green-main);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-outline-green {
            border: 2px solid var(--green-main);
            color: var(--green-main);
            border-radius: 8px;
            font-weight: 600;
            background: transparent;
            transition: all 0.2s;
        }

        .btn-outline-green:hover {
            background: var(--green-main);
            color: #fff;
        }

        /* ── Alerts ─────────────────────────────── */
        .alert {
            border-radius: 10px;
            border: none;
        }

        /* ── Forms ──────────────────────────────── */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid var(--border-color);
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--green-light);
            box-shadow: 0 0 0 3px rgba(76,175,80,0.15);
        }

        .form-label {
            font-weight: 600;
            color: var(--green-dark);
            font-size: 0.9rem;
        }

        /* ── Admin Sidebar ──────────────────────── */
        .admin-sidebar {
            min-height: calc(100vh - 70px);
            background: linear-gradient(180deg, var(--green-dark) 0%, #2e7d32 100%);
        }

        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.65rem 1.2rem;
            border-radius: 8px;
            margin: 2px 8px;
            transition: background 0.2s;
            font-weight: 500;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255,255,255,0.18);
            color: #fff;
        }

        .admin-sidebar .nav-link i {
            width: 22px;
            margin-right: 6px;
        }

        /* ── Tables ─────────────────────────────── */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background: var(--green-pale);
            color: var(--green-dark);
            font-weight: 600;
            border-bottom: 2px solid var(--green-light);
        }

        .table tbody tr:hover {
            background: rgba(76,175,80,0.06);
        }

        /* ── Tabs ───────────────────────────────── */
        .nav-tabs .nav-link {
            color: var(--text-muted);
            font-weight: 600;
            border-radius: 8px 8px 0 0;
            border: 1.5px solid transparent;
        }

        .nav-tabs .nav-link.active {
            color: var(--green-dark);
            background: var(--earth-card);
            border-color: var(--border-color) var(--border-color) var(--earth-card);
        }

        /* ── Hero ───────────────────────────────── */
        .hero-section {
            background: linear-gradient(135deg, var(--green-dark) 0%, #388e3c 50%, #558b2f 100%);
            color: #fff;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }

        .hero-section h1 {
            font-size: 2.4rem;
            font-weight: 700;
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .stat-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            backdrop-filter: blur(4px);
        }

        .stat-card .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
        }

        /* ── Pest image placeholder ─────────────── */
        .img-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, var(--green-pale), #c8e6c9);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            border-radius: 13px 13px 0 0;
        }

        .img-placeholder-sm {
            width: 100%;
            height: 120px;
            background: linear-gradient(135deg, var(--green-pale), #c8e6c9);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            border-radius: 8px;
        }

        /* ── Footer ─────────────────────────────── */
        footer {
            background: var(--green-dark);
            color: rgba(255,255,255,0.8);
            padding: 30px 0;
            margin-top: auto;
        }

        footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
        }

        footer a:hover {
            color: #fff;
        }

        /* ── Animations ─────────────────────────── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease forwards;
        }

        .main-content {
            flex: 1;
            padding: 30px 0;
        }

        /* ── Responsive ─────────────────────────── */
        @media (max-width: 768px) {
            .hero-section h1 { font-size: 1.7rem; }
            .hero-section    { padding: 50px 0; }
        }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════ NAVBAR ══════════════════════════════════ -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="brand-icon">🌾</span>
            <span>Krishi Rakshak</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-fill"></i> {{ __('messages.home') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('crops*') ? 'active' : '' }}" href="{{ route('crops.index') }}">
                        <i class="bi bi-flower2"></i> {{ __('messages.crops') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pests*') ? 'active' : '' }}" href="{{ route('pests.index') }}">
                        <i class="bi bi-bug-fill"></i> {{ __('messages.pests') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('advisory*') ? 'active' : '' }}" href="{{ route('advisory.index') }}">
                        <i class="bi bi-newspaper"></i> {{ __('messages.advisory') }}
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ask') ? 'active' : '' }}" href="{{ route('queries.create') }}">
                        <i class="bi bi-chat-question-fill"></i> {{ __('messages.ask_query') }}
                    </a>
                </li>
                @if(Auth::user()->role === 'farmer')
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('my-queries') ? 'active' : '' }}" href="{{ route('queries.my') }}">
                        <i class="bi bi-journal-text"></i> {{ __('messages.my_queries') }}
                    </a>
                </li>
                @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-3">
                <!-- Language Switcher -->
                <div class="lang-switcher">
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ session('locale', 'en') === 'en' ? 'active-lang' : '' }}">EN</a>
                    <span class="sep">|</span>
                    <a href="{{ route('lang.switch', 'hi') }}" class="{{ session('locale') === 'hi' ? 'active-lang' : '' }}">हिन्दी</a>
                    <span class="sep">|</span>
                    <a href="{{ route('lang.switch', 'pa') }}" class="{{ session('locale') === 'pa' ? 'active-lang' : '' }}">ਪੰਜਾਬੀ</a>
                </div>

                <!-- Auth -->
                @auth
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-nav-cta btn-sm">
                        <i class="bi bi-shield-fill"></i> {{ __('messages.admin_panel') }}
                    </a>
                    @endif
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right"></i> {{ __('messages.logout') }}</a></li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-nav-cta btn-sm">{{ __('messages.register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- ═══════════════════════════════════ FLASH MESSAGES ══════════════════════════ -->
@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

@if(session('error'))
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

<!-- ═══════════════════════════════════ CONTENT ══════════════════════════════════ -->
<main class="main-content">
    @yield('content')
</main>

<!-- ═══════════════════════════════════ FOOTER ══════════════════════════════════ -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h5 class="text-white fw-bold mb-2">🌾 Krishi Rakshak</h5>
                <p class="small mb-0">Web-Based Advisory for Identification and Management of Insect Pest in Agricultural Crops</p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h6 class="text-white fw-bold">Quick Links</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ route('crops.index') }}">{{ __('messages.crops') }}</a></li>
                    <li><a href="{{ route('pests.index') }}">{{ __('messages.pests') }}</a></li>
                    <li><a href="{{ route('advisory.index') }}">{{ __('messages.advisory') }}</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold">{{ __('messages.language') }}</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('lang.switch', 'en') }}" class="btn btn-sm btn-outline-light">EN</a>
                    <a href="{{ route('lang.switch', 'hi') }}" class="btn btn-sm btn-outline-light">हिन्दी</a>
                    <a href="{{ route('lang.switch', 'pa') }}" class="btn btn-sm btn-outline-light">ਪੰਜਾਬੀ</a>
                </div>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.15);">
        <p class="text-center small mb-0">© {{ date('Y') }} Krishi Rakshak — College Project | Laravel 10</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
