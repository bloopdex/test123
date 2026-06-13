@php $isRtl = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" @if($isRtl) dir="rtl" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.title') }}</title>
    @if($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --sidebar-width: 250px;
            --topbar-height: 56px;
        }

        body {
            background-color: #f8f9fa;
            font-family: {{ $isRtl ? "'Cairo', sans-serif" : "'Inter', sans-serif" }};
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            width: var(--sidebar-width);
            position: fixed;
            top: 0; bottom: 0;
            {{ $isRtl ? 'right: 0;' : 'left: 0;' }}
            z-index: 1040;
            transition: transform 0.3s ease;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            background: rgba(255,255,255,0.05);
            padding: 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h5 {
            color: #e2b96a;
            font-weight: 800;
            font-size: 1rem;
            margin: 0;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all 0.2s;
            font-size: 0.92rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(226,185,106,0.15);
            color: #e2b96a;
        }
        .sidebar .section-title {
            color: rgba(255,255,255,0.35);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 16px 20px 4px;
        }

        /* Sidebar — nav prend tout l'espace, footer en bas */
        .sidebar nav { flex: 1; overflow-y: auto; }

        /* Sidebar footer (user + logout) */
        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 14px 16px;
            background: rgba(0,0,0,0.15);
        }
        .sidebar-footer .sb-user {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .sidebar-footer .sb-avatar {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: rgba(226,185,106,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e2b96a;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .sidebar-footer .sb-name {
            color: rgba(255,255,255,0.9);
            font-weight: 600;
            font-size: 0.85rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sidebar-footer .sb-role {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
        }
        .sidebar-footer .sb-logout {
            display: block;
            width: 100%;
            background: rgba(220,53,69,0.15);
            border: 1px solid rgba(220,53,69,0.3);
            color: #f87171;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s;
        }
        .sidebar-footer .sb-logout:hover {
            background: rgba(220,53,69,0.3);
            color: #fca5a5;
        }

        /* ========== OVERLAY MOBILE ========== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }
        .sidebar-overlay.show { display: block; }

        /* Bloquer le scroll du body quand la sidebar mobile est ouverte */
        @media (max-width: 991.98px) {
            body.sidebar-open { overflow: hidden; }
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            {{ $isRtl ? 'margin-right: var(--sidebar-width);' : 'margin-left: var(--sidebar-width);' }}
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin 0.3s ease;
        }

        /* ========== TOPBAR ========== */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 10px 16px;
            position: sticky;
            top: 0;
            z-index: 1020;
            min-height: var(--topbar-height);
            display: flex;
            align-items: center;
        }
        .topbar h4 { color: #1a1a2e; font-weight: 800; margin: 0; font-size: 1rem; }
        .topbar .topbar-date { font-size: 0.78rem; }

        .hamburger-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #1a1a2e;
            padding: 4px 8px;
            cursor: pointer;
            line-height: 1;
        }
        .hamburger-btn:hover { color: #e2b96a; }

        /* ========== PAGE CONTENT ========== */
        .page-content { padding: 20px 16px; flex: 1; }
        @media (min-width: 768px) { .page-content { padding: 24px; } }

        /* ========== FOOTER ========== */
        footer {
            background: #fff;
            border-top: 1px solid #e9ecef;
            padding: 12px 16px;
            color: #6c757d;
            font-size: 0.78rem;
            text-align: center;
        }
        footer .footer-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }
        @media (min-width: 768px) {
            footer .footer-inner { flex-direction: row; justify-content: space-between; }
            footer { padding: 12px 24px; font-size: 0.85rem; }
        }

        /* ========== CARDS & BUTTONS ========== */
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,0.08); border-radius: 10px; }
        .btn-primary { background-color: #0f3460; border-color: #0f3460; }
        .btn-primary:hover { background-color: #16213e; border-color: #16213e; }
        .table th { font-size: 0.78rem; font-weight: 700; color: #6c757d; }
        .table td { font-size: 0.85rem; }

        .product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; }
        .product-thumb-placeholder {
            width: 50px; height: 50px; border-radius: 6px;
            background: #e9ecef; display: flex; align-items: center; justify-content: center;
            color: #adb5bd; font-size: 0.8rem;
        }

        .lang-btn {
            background: rgba(226,185,106,0.15);
            border: 1px solid rgba(226,185,106,0.4);
            color: #e2b96a;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.2s;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .lang-btn:hover { background: rgba(226,185,106,0.3); color: #e2b96a; }

        /* ========== RESPONSIVE ========== */

        /* Tablette : sidebar masquée, toggle visible */
        @media (max-width: 991.98px) {
            .sidebar {
                {{ $isRtl ? 'transform: translateX(100%);' : 'transform: translateX(-100%);' }}
            }
            .sidebar.open { transform: translateX(0); }
            .main-content {
                {{ $isRtl ? 'margin-right: 0;' : 'margin-left: 0;' }}
            }
            .hamburger-btn { display: inline-block; }
            .topbar { padding: 10px 12px; }
            .topbar h4 { font-size: 0.9rem; }
        }

        /* Desktop : sidebar toujours visible */
        @media (min-width: 992px) {
            .sidebar { transform: translateX(0) !important; }
            .sidebar-overlay { display: none !important; }
        }

        /* Très petit mobile */
        @media (max-width: 575.98px) {
            .topbar .topbar-date { display: none; }
            .topbar h4 { font-size: 0.82rem; }
            .topbar { padding: 8px 10px; gap: 8px; }
            .page-content { padding: 12px 8px; }
            .h2, h2 { font-size: 1.2rem !important; }
            .fs-5 { font-size: 1rem !important; }
            .btn-sm { font-size: 0.75rem; padding: 4px 10px; }
            .card-body { padding: 12px !important; }
            .card-body.p-4, .card-body.p-5 { padding: 14px !important; }
            footer { font-size: 0.7rem; padding: 8px 10px; }
            .table th, .table td { font-size: 0.72rem; padding: 6px 8px; }
        }
    </style>
</head>
<body>

{{-- Overlay mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-box-seam me-2"></i>{{ __('app.app_name') }}</h5>
        <small style="color: rgba(255,255,255,0.4); font-size: 0.72rem;">{{ __('app.app_subtitle') }}</small>
    </div>
    <nav class="mt-2">
        <div class="section-title">{{ __('app.nav_main') }}</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" onclick="closeSidebarOnMobile()">
            <i class="bi bi-speedometer2 me-2"></i> {{ __('app.nav_dashboard') }}
        </a>
        <div class="section-title">{{ __('app.nav_catalogue') }}</div>
        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" onclick="closeSidebarOnMobile()">
            <i class="bi bi-tags me-2"></i> {{ __('app.nav_categories') }}
        </a>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" onclick="closeSidebarOnMobile()">
            <i class="bi bi-box me-2"></i> {{ __('app.nav_products') }}
        </a>
        <div class="section-title">{{ __('app.nav_management') }}</div>
        <a href="{{ route('clients.index') }}" class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" onclick="closeSidebarOnMobile()">
            <i class="bi bi-people me-2"></i> {{ __('app.nav_clients') }}
        </a>
        <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" onclick="closeSidebarOnMobile()">
            <i class="bi bi-receipt me-2"></i> {{ __('app.nav_sales') }}
        </a>
    </nav>

    {{-- Footer sidebar : User + Logout --}}
    @auth
    <div class="sidebar-footer">
        <div class="sb-user">
            <div class="sb-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <div class="sb-name">{{ Auth::user()->name }}</div>
                <div class="sb-role">Administrateur</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sb-logout">
                <i class="bi bi-box-arrow-right me-2"></i>{{ __('app.btn_logout') }}
            </button>
        </form>
    </div>
    @endauth
</aside>

{{-- Contenu principal --}}
<div class="main-content" id="mainContent">
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <h4 class="d-none d-sm-block"><i class="bi bi-gem me-2" style="color:#e2b96a;"></i>{{ __('app.title') }}</h4>
            <h4 class="d-sm-none"><i class="bi bi-gem me-1" style="color:#e2b96a;"></i>{{ __('app.app_name') }}</h4>
        </div>
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <span class="text-muted topbar-date">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->format('d/m/Y') }}
            </span>
            <a href="{{ route('lang.switch', __('app.lang_switch')) }}" class="lang-btn">
                <i class="bi bi-translate me-1"></i><span class="d-none d-sm-inline">{{ __('app.lang_btn') }}</span>
            </a>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer>
        <div class="footer-inner">
            <span>&copy; {{ date('Y') }} {{ __('app.title') }} — {{ __('app.footer_rights') }}</span>
            <span>{{ __('app.footer_tagline') }}</span>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('sidebarOverlay');
        var isOpen = sidebar.classList.toggle('open');
        overlay.classList.toggle('show');

        // Lock / unlock body scroll sur mobile
        if (window.innerWidth < 992) {
            document.body.classList.toggle('sidebar-open', isOpen);
        }
    }
    function closeSidebarOnMobile() {
        if (window.innerWidth < 992) {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
            document.body.classList.remove('sidebar-open');
        }
    }
    // Clic sur l'overlay
    document.getElementById('sidebarOverlay').addEventListener('click', function() {
        closeSidebarOnMobile();
    });
    // Clic hors sidebar sur le contenu principal
    document.getElementById('mainContent').addEventListener('click', function(e) {
        if (window.innerWidth < 992 && document.getElementById('sidebar').classList.contains('open') && !e.target.closest('.sidebar') && !e.target.closest('.hamburger-btn')) {
            closeSidebarOnMobile();
        }
    });
    // Fermer au resize desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('show');
            document.body.classList.remove('sidebar-open');
        }
    });
</script>
@stack('scripts')
</body>
</html>
