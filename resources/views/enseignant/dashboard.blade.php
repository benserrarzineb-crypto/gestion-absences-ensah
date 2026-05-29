<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Enseignant</title>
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
    <h2><i class="fa-solid fa-graduation-cap"></i> ENSAH — Espace Enseignant</h2>

    <div>
        Bonjour, <strong>{{ auth()->user()->name ?? 'Enseignant' }}</strong>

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
        <h1>Bienvenue, {{ auth()->user()->name ?? 'Enseignant' }} 👋</h1>
        <p>Rôle : enseignant</p>
    </div>

    <div class="section-title">Gestion des absences</div>

    <div class="grid">

        <a href="{{ route('enseignant.absences.saisie') }}" class="card">
            <div class="icon red"><i class="fa-solid fa-pen-to-square"></i></div>
            <h3>Saisie des absences</h3>
            <p>Marquer les absences des étudiants</p>
        </a>

        <a href="{{ route('enseignant.etudiants.fiche') }}" class="card">
            <div class="icon purple"><i class="fa-solid fa-user-graduate"></i></div>
            <h3>Fiche étudiant</h3>
            <p>Consulter la fiche d’un étudiant</p>
        </a>

        <a href="{{ route('enseignant.permissions.index') }}" class="card">
            <div class="icon green"><i class="fa-solid fa-check"></i></div>
            <h3>Permissions</h3>
            <p>Traiter les demandes de permission</p>
        </a>

    </div>

</div>

</body>
</html>