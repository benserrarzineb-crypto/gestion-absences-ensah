<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #111827;
        }

        .topbar {
            height: 65px;
            background: #5b67dc;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 18px;
        }

        .logout {
            background: rgba(255,255,255,0.18);
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 12px;
            cursor: pointer;
        }

        .container {
            padding: 32px;
        }

        .welcome {
            background: white;
            border-left: 4px solid #5b67dc;
            border-radius: 18px;
            padding: 30px 38px;
            margin-bottom: 35px;
        }

        .welcome h1 {
            margin: 0;
            font-size: 25px;
        }

        .welcome p {
            margin-top: 8px;
            color: #6b7280;
        }

        .section-title {
            margin: 30px 0 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 14px;
            color: #7b8190;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 28px;
            height: 125px;
            text-decoration: none;
            color: #111827;
            box-shadow: 0 8px 24px rgba(0,0,0,0.04);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            border: 1px solid #5b67dc;
        }

        .icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .purple { background: #eeebff; color: #5b67dc; }
        .green { background: #e8f8f1; color: #2f9e75; }
        .yellow { background: #fff6dc; color: #c79b19; }
        .red { background: #fdecef; color: #c94f63; }

        .card h3 {
            margin: 0;
            font-size: 18px;
        }

        .card p {
            margin-top: 8px;
            color: #7b8190;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="topbar">
    <h2><i class="fa-solid fa-graduation-cap"></i> ENSAH — Gestion des absences</h2>

    <div>
        Bonjour, <strong>{{ auth()->user()->name ?? 'Administrateur' }}</strong>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="container">

    <div class="welcome">
        <h1>Bienvenue, {{ auth()->user()->name ?? 'Administrateur' }} 👋</h1>
        <p>Rôle : admin</p>
    </div>

    <!-- ANCIENNES FONCTIONNALITÉS -->
    <div class="section-title">Gestion des étudiants</div>

    <div class="grid">
        <a href="{{ route('admin.comptes.index') }}" class="card">
            <div class="icon purple"><i class="fa-solid fa-users"></i></div>
            <h3>Liste des étudiants</h3>
            <p>Consulter, rechercher et gérer les étudiants</p>
        </a>

        <a href="{{ route('admin.comptes.create') }}" class="card">
            <div class="icon green"><i class="fa-solid fa-user-plus"></i></div>
            <h3>Ajouter un étudiant</h3>
            <p>Enregistrer un nouvel étudiant</p>
        </a>

        <a href="{{ route('admin.comptes.index') }}" class="card">
            <div class="icon yellow"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h3>Recherche</h3>
            <p>Recherche par nom, Massar ou CIN</p>
        </a>
    </div>

    <div class="section-title">Structure pédagogique</div>

    <div class="grid">
        <a href="#" class="card">
            <div class="icon purple"><i class="fa-solid fa-building-columns"></i></div>
            <h3>Filières</h3>
            <p>Gérer les filières et coordonnateurs</p>
        </a>

        <a href="#" class="card">
            <div class="icon green"><i class="fa-solid fa-book-open"></i></div>
            <h3>Modules & Éléments</h3>
            <p>Gérer les modules et matières</p>
        </a>

        <a href="#" class="card">
            <div class="icon yellow"><i class="fa-solid fa-chalkboard"></i></div>
            <h3>Classes</h3>
            <p>Gérer les classes et niveaux</p>
        </a>
    </div>

    <div class="section-title">Absences — Enseignant</div>

    <div class="grid">
        <a href="{{ route('admin.absences.saisie') }}" class="card">
            <div class="icon red"><i class="fa-solid fa-calendar-xmark"></i></div>
            <h3>Saisie des absences</h3>
            <p>Marquer les absences des étudiants</p>
        </a>

        <a href="{{ route('admin.absences.index') }}" class="card">
            <div class="icon yellow"><i class="fa-solid fa-xmark"></i></div>
            <h3>Annuler une absence</h3>
            <p>Annuler selon le seuil configuré</p>
        </a>

        <a href="{{ route('admin.justifications.index') }}" class="card">
            <div class="icon green"><i class="fa-solid fa-check"></i></div>
            <h3>Permissions</h3>
            <p>Traiter les demandes de permission</p>
        </a>
    </div>

    <!-- NOUVELLES FONCTIONNALITÉS AJOUTÉES -->
    <div class="section-title">Administration</div>

    <div class="grid">
        <a href="{{ route('admin.comptes.index') }}" class="card">
            <div class="icon purple"><i class="fa-solid fa-users-gear"></i></div>
            <h3>Gestion des comptes</h3>
            <p>Gérer les administrateurs, enseignants et étudiants</p>
        </a>

        <a href="{{ route('admin.absences.index') }}" class="card">
            <div class="icon red"><i class="fa-solid fa-calendar-days"></i></div>
            <h3>Absences</h3>
            <p>Consulter, modifier ou annuler les absences</p>
        </a>

        <a href="{{ route('admin.justifications.index') }}" class="card">
            <div class="icon green"><i class="fa-solid fa-file-circle-check"></i></div>
            <h3>Justifications</h3>
            <p>Traiter les justifications des étudiants</p>
        </a>

        <a href="{{ route('admin.reclamations.index') }}" class="card">
            <div class="icon yellow"><i class="fa-solid fa-circle-exclamation"></i></div>
            <h3>Réclamations</h3>
            <p>Lire et répondre aux réclamations</p>
        </a>

        <a href="{{ route('admin.logs.connexions') }}" class="card">
            <div class="icon purple"><i class="fa-solid fa-clock-rotate-left"></i></div>
            <h3>Logs connexions</h3>
            <p>Voir l’historique des connexions</p>
        </a>
    </div>

</div>

</body>
</html>