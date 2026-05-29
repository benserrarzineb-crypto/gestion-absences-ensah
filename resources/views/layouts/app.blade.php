<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENSAH — Gestion des Absences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --sidebar-w: 255px;
            --topbar-h: 60px;
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #eef2ff;
            --ink: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --surface: #f8fafc;
            --white: #ffffff;
            --red: #ef4444;
            --green: #10b981;
            --amber: #f59e0b;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--ink);
            font-size: 14px;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--primary);
            display: flex;
            flex-direction: column;
            z-index: 200;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.2);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 16px;
            flex-shrink: 0;
        }

        .brand-text-main {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: white;
            line-height: 1.1;
        }

        .brand-text-sub {
            font-size: 10.5px;
            color: rgba(255,255,255,0.6);
            letter-spacing: 0.5px;
            margin-top: 1px;
        }

        .sidebar-user {
            margin: 14px 14px 0;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 10px 13px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .u-avatar {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.25);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 600; color: white;
            flex-shrink: 0;
        }

        .u-name {
            font-size: 13px; font-weight: 600;
            color: white;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .u-role {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            text-transform: capitalize;
        }

        .nav-body {
            flex: 1;
            overflow-y: auto;
            padding: 18px 12px 8px;
            scrollbar-width: none;
        }

        .nav-body::-webkit-scrollbar { display: none; }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.45);
            padding: 0 8px;
            margin-bottom: 5px;
        }

        .nav-section-label:not(:first-child) { margin-top: 18px; }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 1px;
            transition: background 0.15s, color 0.15s;
        }

        .nav-link-item i { font-size: 15px; width: 17px; text-align: center; flex-shrink: 0; }

        .nav-link-item:hover { background: rgba(255,255,255,0.12); color: white; }

        .nav-link-item.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
        }

        .sidebar-foot {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
        }

        .btn-logout:hover { background: rgba(255,255,255,0.2); color: white; }

        /* ── MAIN ── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--topbar-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--ink);
        }

        .topbar-right { display: flex; align-items: center; gap: 8px; }

        .topbar-avatar {
            width: 34px; height: 34px;
            background: var(--primary);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 600; color: white;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            color: var(--muted);
            font-size: 20px;
            cursor: pointer;
            margin-right: 10px;
        }

        .content-area { padding: 26px 30px; flex: 1; }

        .page-header { margin-bottom: 22px; }

        .page-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 3px;
        }

        .page-header p { color: var(--muted); font-size: 13.5px; }

        /* Cards */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .card-header-custom {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title-custom { font-size: 14px; font-weight: 600; color: var(--ink); }

        /* Action cards (dashboard style) */
        .action-card {
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 22px 20px;
            text-decoration: none;
            color: var(--ink);
            display: block;
            transition: all 0.2s;
            cursor: pointer;
        }

        .action-card:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 16px rgba(79,70,229,0.1);
            transform: translateY(-2px);
            color: var(--ink);
        }

        .action-card .ac-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .action-card .ac-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .action-card .ac-desc { font-size: 12.5px; color: var(--muted); }

        /* Stat cards */
        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; margin-bottom: 12px; }
        .stat-icon.blue  { background: #eff6ff; color: #2563eb; }
        .stat-icon.green { background: #ecfdf5; color: var(--green); }
        .stat-icon.amber { background: #fffbeb; color: var(--amber); }
        .stat-icon.red   { background: #fef2f2; color: var(--red); }
        .stat-icon.violet { background: #eef2ff; color: var(--primary); }

        .stat-value { font-family: 'Space Grotesk', sans-serif; font-size: 26px; font-weight: 700; color: var(--ink); line-height: 1; margin-bottom: 3px; }
        .stat-label { font-size: 12px; color: var(--muted); font-weight: 500; }

        /* Table */
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom thead th { background: var(--surface); padding: 10px 15px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.7px; color: var(--muted); border-bottom: 1px solid var(--border); }
        .table-custom tbody td { padding: 13px 15px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .table-custom tbody tr:hover { background: #f8faff; }
        .table-custom tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .badge-custom { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-blue  { background: #eff6ff; color: #1d4ed8; }
        .badge-green { background: #ecfdf5; color: #065f46; }
        .badge-amber { background: #fffbeb; color: #92400e; }
        .badge-red   { background: #fef2f2; color: #991b1b; }
        .badge-gray  { background: #f1f5f9; color: #475569; }
        .badge-violet { background: #eef2ff; color: #3730a3; }

        /* Buttons */
        .btn-primary-custom { background: var(--primary); color: white; border: none; padding: 8px 16px; border-radius: 9px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: all 0.15s; font-family: 'DM Sans', sans-serif; }
        .btn-primary-custom:hover { background: var(--primary-dark); color: white; transform: translateY(-1px); }
        .btn-secondary-custom { background: var(--white); color: #475569; border: 1px solid var(--border); padding: 7px 14px; border-radius: 9px; font-size: 13px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: all 0.15s; font-family: 'DM Sans', sans-serif; }
        .btn-secondary-custom:hover { background: var(--surface); border-color: #cbd5e1; color: #334155; }
        .btn-danger-custom { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 13px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s; font-family: 'DM Sans', sans-serif; }
        .btn-danger-custom:hover { background: #fee2e2; }

        /* Alerts */
        .alert-custom { padding: 12px 16px; border-radius: 10px; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 9px; margin-bottom: 18px; }
        .alert-success-custom { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error-custom { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

        /* Forms */
        .form-label-custom { font-size: 12.5px; font-weight: 600; color: #374151; margin-bottom: 5px; display: block; }
        .form-control-custom { width: 100%; padding: 8px 13px; border: 1px solid var(--border); border-radius: 9px; font-size: 13.5px; font-family: 'DM Sans', sans-serif; color: var(--ink); background: var(--white); transition: all 0.15s; outline: none; }
        .form-control-custom:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }

        /* Section label */
        .section-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: var(--muted); margin-bottom: 12px; margin-top: 8px; }

        /* Sidebar overlay mobile */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 199; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(calc(-1 * var(--sidebar-w))); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .main-wrapper { margin-left: 0; }
            .hamburger { display: block; }
            .content-area { padding: 18px 16px; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
        <div>
            <div class="brand-text-main">ENSAH</div>
            <div class="brand-text-sub">Gestion des absences</div>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="u-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div style="overflow:hidden;">
            <div class="u-name">{{ auth()->user()->name }}</div>
            <div class="u-role">{{ auth()->user()->role }}</div>
        </div>
    </div>

    <nav class="nav-body">
        @if(auth()->user()->isAdmin())
        <div class="nav-section-label">Administration</div>
        <a href="{{ route('admin.comptes.index') }}" class="nav-link-item {{ request()->is('admin/comptes*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Gestion des comptes
        </a>
        <a href="{{ route('admin.absences.index') }}" class="nav-link-item {{ request()->is('admin/absences*') ? 'active' : '' }}">
            <i class="fas fa-calendar-times"></i> Absences
        </a>
        <a href="{{ route('admin.justifications.index') }}" class="nav-link-item {{ request()->is('admin/justifications*') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i> Justifications
        </a>
        <a href="{{ route('admin.reclamations.index') }}" class="nav-link-item {{ request()->is('admin/reclamations*') ? 'active' : '' }}">
            <i class="fas fa-exclamation-circle"></i> Réclamations
        </a>
        <div class="nav-section-label">Système</div>
        <a href="{{ route('admin.logs.connexions') }}" class="nav-link-item {{ request()->is('admin/logs*') ? 'active' : '' }}">
            <i class="fas fa-history"></i> Logs connexions
        </a>
        @endif

        @if(auth()->user()->isEnseignant())
        <div class="nav-section-label">Enseignant</div>
        <a href="{{ route('enseignant.absences.saisie') }}" class="nav-link-item {{ request()->is('enseignant/absences*') ? 'active' : '' }}">
            <i class="fas fa-edit"></i> Saisir absences
        </a>
        <a href="{{ route('enseignant.permissions.index') }}" class="nav-link-item {{ request()->is('enseignant/permissions*') ? 'active' : '' }}">
            <i class="fas fa-envelope-open-text"></i> Demandes permission
        </a>
        @endif
    </nav>

    <div class="sidebar-foot">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

<div class="main-wrapper">
    <header class="topbar">
        <div style="display:flex; align-items:center;">
            <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        </div>
    </header>

    <main class="content-area">
        @if(session('success'))
        <div class="alert-custom alert-success-custom">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert-custom alert-error-custom">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openSidebar() {
    document.getElementById('sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}
</script>
@yield('scripts')
</body>
</html>