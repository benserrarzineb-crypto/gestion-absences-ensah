<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche étudiant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{margin:0;font-family:Arial,sans-serif;background:#f4f6fb;color:#111827}
        .topbar{height:70px;background:#5b67dc;color:white;display:flex;align-items:center;justify-content:space-between;padding:0 35px}
        .brand{font-weight:bold;font-size:18px}
        .nav a,.logout{color:white;text-decoration:none;background:rgba(255,255,255,.18);padding:10px 16px;border-radius:12px;border:none;cursor:pointer;margin-left:8px}
        .container{max-width:1100px;margin:35px auto;padding:0 25px}
        .page-header{background:white;border-radius:22px;padding:28px 32px;margin-bottom:25px}
        .page-header h1{margin:0;font-size:30px}
        .page-header p{color:#6b7280;margin:8px 0 0}
        .card{background:white;border-radius:22px;padding:28px;margin-bottom:25px;box-shadow:0 12px 30px rgba(0,0,0,.05)}
        .form-grid{display:grid;grid-template-columns:1fr auto;gap:15px}
        input{height:48px;border:1px solid #d1d5db;border-radius:14px;padding:0 14px;font-size:15px}
        input:focus{outline:none;border-color:#5b67dc;box-shadow:0 0 0 3px rgba(91,103,220,.15)}
        .btn-primary{background:#5b67dc;color:white;border:none;padding:0 22px;border-radius:14px;font-weight:bold;cursor:pointer}
        table{width:100%;border-collapse:collapse}
        th{background:#f1f3fb;padding:16px;text-align:left}
        td{padding:16px;border-bottom:1px solid #e5e7eb}
        .badge{padding:8px 12px;border-radius:20px;font-size:12px;font-weight:bold}
        .red{background:#ffe4e6;color:#e11d48}
        .green{background:#dcfce7;color:#16a34a}
        .empty{text-align:center;color:#94a3b8;padding:35px}
    </style>
</head>

<body>

<div class="topbar">
    <div class="brand">
        <i class="fa-solid fa-graduation-cap"></i> ENSAH — Espace Enseignant
    </div>

    <div class="nav">
        <a href="{{ route('enseignant.dashboard') }}">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <a href="{{ route('enseignant.absences.saisie') }}">
            <i class="fa-solid fa-pen-to-square"></i> Saisie absences
        </a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="container">

    <div class="page-header">
        <h1><i class="fa-solid fa-user-graduate"></i> Fiche étudiant</h1>
        <p>Rechercher un étudiant et consulter ses informations.</p>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('enseignant.etudiants.fiche') }}" class="form-grid">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom, prénom, Massar ou CIN...">
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i> Rechercher
            </button>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Massar</th>
                    <th>Email</th>
                    <th>Absences</th>
                    <th>État</th>
                </tr>
            </thead>

            <tbody>
            @forelse($etudiants ?? [] as $etudiant)
                <tr>
                    <td>{{ $etudiant->nom ?? '-' }}</td>
                    <td>{{ $etudiant->prenom ?? '-' }}</td>
                    <td>{{ $etudiant->massar ?? '-' }}</td>
                    <td>{{ $etudiant->email ?? '-' }}</td>
                    <td>{{ $etudiant->absences_count ?? $etudiant->absences->count() ?? 0 }}</td>
                    <td>
                        @if(($etudiant->absences_count ?? 0) > 5)
                            <span class="badge red">À surveiller</span>
                        @else
                            <span class="badge green">Normal</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Aucun étudiant trouvé.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>