<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENSAH — Gestion des absences</title>
    <!-- Utilisation de la police Inter pour un look plus moderne -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue:     #5b6ef5; /* Bleu exact du dashboard */
            --white:    #ffffff;
            --bg-gray:  #f8fafc; /* Gris très clair du fond */
            --border:   #eef2f6;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gray);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        /* ── HEADER ── */
        .header {
            background: var(--blue);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 16px;
            font-weight: 700;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-greeting {
            font-size: 14px;
            color: rgba(255,255,255,0.9);
        }

        .header-greeting strong { color: white; font-weight: 600; }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-logout:hover { background: rgba(255,255,255,0.25); }

        /* ── MAIN CONTAINER ── */
        .main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Welcome card */
        .welcome-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        .welcome-card h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .welcome-card p {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Section label */
        .section-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 20px;
            margin-top: 30px;
        }

        /* Cards grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
            display: block;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        /* L'effet "Selected/Active" de l'image */
        .card.active {
            border: 2px solid #5b6ef5;
            box-shadow: 0 4px 12px rgba(91,110,245,0.15);
        }

        /* Icon box */
        .card-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }

        .card-icon svg { width: 24px; height: 24px; }

        /* Couleurs exactes des icônes */
        .icon-blue    { background: #eff6ff; color: #3b82f6; }
        .icon-green   { background: #f0fdf4; color: #22c55e; }
        .icon-yellow  { background: #fffbeb; color: #eab308; }
        .icon-teal    { background: #f0fdfa; color: #14b8a6; }
        .icon-red     { background: #fef2f2; color: #ef4444; }
        .icon-orange  { background: #fff7ed; color: #f97316; }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .card-desc {
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="header-brand">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        ENSAH — Gestion des absences
    </div>
    <div class="header-right">
        <div class="header-greeting">Bonjour, <strong>admin</strong></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="main">
    <div class="welcome-card">
        <h1>Bienvenue, admin 👋</h1>
        <p>Rôle : <strong>admin</strong></p>
    </div>

    <!-- SECTION 1 -->
    <div class="section-label">Gestion des étudiants</div>
    <div class="cards-grid">
        <a href="#" class="card active">
            <div class="card-icon icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="card-title">Liste des étudiants</div>
            <div class="card-desc">Consulter, rechercher et gérer les étudiants</div>
        </a>

        <a href="#" class="card">
            <div class="card-icon icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            </div>
            <div class="card-title">Ajouter un étudiant</div>
            <div class="card-desc">Enregistrer un nouvel étudiant</div>
        </a>

        <a href="#" class="card">
            <div class="card-icon icon-yellow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <div class="card-title">Recherche</div>
            <div class="card-desc">Recherche par nom, Massar ou CIN</div>
        </a>
    </div>

    <!-- SECTION 2 -->
    <div class="section-label">Structure pédagogique</div>
    <div class="cards-grid">
        <a href="#" class="card">
            <div class="card-icon icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 7v14M21 7v14M9 21V11h6v10M2 7l10-5 10 5"/></svg>
            </div>
            <div class="card-title">Filières</div>
            <div class="card-desc">Gérer les filières et coordonnateurs</div>
        </a>

        <a href="#" class="card">
            <div class="card-icon icon-teal">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div class="card-title">Modules & Éléments</div>
            <div class="card-desc">Gérer les modules et matières</div>
        </a>

        <a href="#" class="card">
            <div class="card-icon icon-yellow">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
            </div>
            <div class="card-title">Classes</div>
            <div class="card-desc">Gérer les classes et niveaux</div>
        </a>
    </div>

    <!-- SECTION 3 -->
    <div class="section-label">Absences — Enseignant</div>
    <div class="cards-grid">
        <a href="#" class="card">
            <div class="card-icon icon-red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="9" y1="14" x2="15" y2="20"/><line x1="15" y1="14" x2="9" y2="20"/></svg>
            </div>
            <div class="card-title">Saisie des absences</div>
            <div class="card-desc">Marquer les absences des étudiants</div>
        </a>

        <a href="#" class="card">
            <div class="card-icon icon-orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            </div>
            <div class="card-title">Annuler une absence</div>
            <div class="card-desc">Annuler selon le seuil configuré</div>
        </a>

        <a href="#" class="card">
            <div class="card-icon icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div class="card-title">Permissions</div>
            <div class="card-desc">Traiter les demandes de permission</div>
        </a>
    </div>
</div>

</body>
</html>