<?php
session_start();
require_once 'includes/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 16px; font-weight: 700; }
        .navbar-user { color: rgba(255,255,255,0.8); font-size: 13px; display: flex; align-items: center; gap: 12px; }
        .btn-logout { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; cursor: pointer; text-decoration: none; }
        .btn-logout:hover { background: rgba(255,255,255,0.25); }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .welcome { background: #fff; border-radius: 16px; padding: 1.5rem 2rem; margin-bottom: 2rem; border-left: 4px solid #5b6fd6; }
        .welcome h1 { font-size: 20px; color: #0d1b3e; margin-bottom: 4px; }
        .welcome p { font-size: 13px; color: #999; }
        .section-title { font-size: 13px; color: #999; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; margin: 1.5rem 0 0.8rem; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        @media(max-width:768px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width:480px) { .grid { grid-template-columns: 1fr; } }
        .card { background: #fff; border-radius: 16px; padding: 1.5rem; text-decoration: none; border: 1px solid #eee; transition: transform 0.2s, box-shadow 0.2s; display: block; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(91,111,214,0.1); border-color: #5b6fd6; }
        .card-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
        .card-icon i { font-size: 24px; }
        .card h3 { font-size: 15px; color: #0d1b3e; margin-bottom: 4px; }
        .card p { font-size: 12px; color: #999; line-height: 1.5; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-school" style="margin-right:8px;"></i>
        ENSAH — Gestion des absences
    </span>
    <div class="navbar-user">
        <span>Bonjour, <strong><?= htmlspecialchars($_SESSION['login']) ?></strong></span>
        <a href="logout.php" class="btn-logout">
            <i class="ti ti-logout" style="font-size:13px;"></i>
            Déconnexion
        </a>
    </div>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Bienvenue, <?= htmlspecialchars($_SESSION['login']) ?> 👋</h1>
        <p>Rôle : <strong><?= htmlspecialchars($_SESSION['role']) ?></strong></p>
    </div>

    <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'enseignant'): ?>

    <?php if ($_SESSION['role'] === 'admin'): ?>

    <!-- MODULE 1 — Gestion des étudiants (Admin seulement) -->
    <p class="section-title">Gestion des étudiants</p>
    <div class="grid">

        <a href="modules/etudiants/liste.php" class="card">
            <div class="card-icon" style="background:#eef1fd;">
                <i class="ti ti-users" style="color:#5b6fd6;"></i>
            </div>
            <h3>Liste des étudiants</h3>
            <p>Consulter, rechercher et gérer les étudiants</p>
        </a>

        <a href="modules/etudiants/ajouter.php" class="card">
            <div class="card-icon" style="background:#e8f5e9;">
                <i class="ti ti-user-plus" style="color:#1D9E75;"></i>
            </div>
            <h3>Ajouter un étudiant</h3>
            <p>Enregistrer un nouvel étudiant</p>
        </a>

        <a href="modules/etudiants/recherche.php" class="card">
            <div class="card-icon" style="background:#fff8e1;">
                <i class="ti ti-search" style="color:#EF9F27;"></i>
            </div>
            <h3>Recherche</h3>
            <p>Recherche par nom, Massar ou CIN</p>
        </a>

        <a href="modules/etudiants/statistiques.php" class="card">
            <div class="card-icon" style="background:#fce4ec;">
                <i class="ti ti-chart-bar" style="color:#e53935;"></i>
            </div>
            <h3>Statistiques</h3>
            <p>Statistiques d'absences par classe</p>
        </a>

        <a href="modules/etudiants/import.php" class="card">
            <div class="card-icon" style="background:#e8f5e9;">
                <i class="ti ti-upload" style="color:#1D9E75;"></i>
            </div>
            <h3>Import CSV</h3>
            <p>Importer des étudiants depuis un fichier CSV</p>
        </a>

        <a href="modules/etudiants/corbeille.php" class="card">
            <div class="card-icon" style="background:#fff5f5;">
                <i class="ti ti-trash" style="color:#dc2626;"></i>
            </div>
            <h3>Corbeille</h3>
            <p>Restaurer les étudiants supprimés</p>
        </a>

    </div>

    <!-- MODULE 3 — Structure pédagogique (Admin seulement) -->
    <p class="section-title">Structure pédagogique</p>
    <div class="grid">

        <a href="modules/structure/filieres.php" class="card">
            <div class="card-icon" style="background:#eef1fd;">
                <i class="ti ti-building" style="color:#5b6fd6;"></i>
            </div>
            <h3>Filières</h3>
            <p>Gérer les filières et coordonnateurs</p>
        </a>

        <a href="modules/structure/niveaux.php" class="card">
            <div class="card-icon" style="background:#eef1fd;">
                <i class="ti ti-layers" style="color:#5b6fd6;"></i>
            </div>
            <h3>Niveaux</h3>
            <p>Gérer les niveaux par filière</p>
        </a>

        <a href="modules/structure/classes.php" class="card">
            <div class="card-icon" style="background:#fff8e1;">
                <i class="ti ti-chalkboard" style="color:#EF9F27;"></i>
            </div>
            <h3>Classes</h3>
            <p>Gérer les classes et niveaux</p>
        </a>

        <a href="modules/structure/modules.php" class="card">
            <div class="card-icon" style="background:#e8f5e9;">
                <i class="ti ti-book" style="color:#1D9E75;"></i>
            </div>
            <h3>Modules</h3>
            <p>Gérer les modules pédagogiques</p>
        </a>

        <a href="modules/structure/elements.php" class="card">
            <div class="card-icon" style="background:#fce4ec;">
                <i class="ti ti-list" style="color:#e53935;"></i>
            </div>
            <h3>Éléments</h3>
            <p>Gérer les matières par module</p>
        </a>

    </div>

    <?php endif; ?>

    <!-- MODULE 5.1 — Absences Enseignant (Admin + Enseignant) -->
    <p class="section-title">Absences — Enseignant</p>
    <div class="grid">

        <a href="modules/absences/saisie.php" class="card">
            <div class="card-icon" style="background:#fce4ec;">
                <i class="ti ti-calendar-off" style="color:#e53935;"></i>
            </div>
            <h3>Saisie des absences</h3>
            <p>Marquer les absences des étudiants</p>
        </a>

        <a href="modules/absences/annuler.php" class="card">
            <div class="card-icon" style="background:#fff8e1;">
                <i class="ti ti-x" style="color:#EF9F27;"></i>
            </div>
            <h3>Annuler une absence</h3>
            <p>Annuler selon le seuil configuré</p>
        </a>

        <a href="modules/absences/permissions.php" class="card">
            <div class="card-icon" style="background:#e8f5e9;">
                <i class="ti ti-check" style="color:#1D9E75;"></i>
            </div>
            <h3>Permissions</h3>
            <p>Traiter les demandes de permission</p>
        </a>

        <a href="modules/absences/fiche_etudiant.php" class="card">
            <div class="card-icon" style="background:#eef1fd;">
                <i class="ti ti-user-search" style="color:#5b6fd6;"></i>
            </div>
            <h3>Fiche étudiant</h3>
            <p>Chercher la fiche d'absence d'un étudiant</p>
        </a>

    </div>

    <?php endif; ?>

</div>

</body>
</html>