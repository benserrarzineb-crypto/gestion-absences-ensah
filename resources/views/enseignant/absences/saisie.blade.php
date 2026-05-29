<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie des absences</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{margin:0;font-family:Arial,sans-serif;background:#f4f6fb;color:#111827}
        .topbar{height:70px;background:#5b67dc;color:white;display:flex;align-items:center;justify-content:space-between;padding:0 35px}
        .brand{font-weight:bold;font-size:18px}
        .nav a,.logout{color:white;text-decoration:none;background:rgba(255,255,255,.18);padding:10px 16px;border-radius:12px;border:none;cursor:pointer;margin-left:8px}
        .container{max-width:1150px;margin:35px auto;padding:0 25px}
        .page-header{background:white;border-radius:22px;padding:28px 32px;margin-bottom:25px}
        .page-header h1{margin:0;font-size:30px}
        .page-header p{color:#6b7280;margin:8px 0 0}
        .grid{display:grid;grid-template-columns:360px 1fr;gap:25px}
        .card{background:white;border-radius:22px;padding:28px;box-shadow:0 12px 30px rgba(0,0,0,.05)}
        .card h3{margin-top:0;margin-bottom:22px;font-size:20px}
        .form-group{display:flex;flex-direction:column;margin-bottom:18px}
        label{font-weight:bold;margin-bottom:8px;color:#374151}
        input,select{height:48px;border:1px solid #d1d5db;border-radius:14px;padding:0 14px;font-size:15px}
        input:focus,select:focus{outline:none;border-color:#5b67dc;box-shadow:0 0 0 3px rgba(91,103,220,.15)}
        .btn-primary{width:100%;background:#5b67dc;color:white;border:none;padding:14px;border-radius:14px;font-weight:bold;cursor:pointer;font-size:15px}
        .empty{text-align:center;color:#94a3b8;padding:60px 20px}
        .empty i{font-size:45px;margin-bottom:12px;color:#94a3b8}
        table{width:100%;border-collapse:collapse}
        th{background:#f1f3fb;padding:15px;text-align:left;font-size:14px}
        td{padding:15px;border-bottom:1px solid #e5e7eb}
        .btn-save{margin-top:20px;background:#5b67dc;color:white;border:none;padding:13px 22px;border-radius:14px;font-weight:bold;cursor:pointer}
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

        <a href="{{ route('enseignant.permissions.index') }}">
            <i class="fa-solid fa-envelope-open-text"></i> Permissions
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
        <h1><i class="fa-solid fa-pen-to-square"></i> Saisie des absences</h1>
        <p>Sélectionnez les étudiants absents et validez.</p>
    </div>

    <div class="grid">

        <div class="card">
            <h3><i class="fa-solid fa-gear"></i> Paramètres</h3>

            <form method="GET" action="{{ route('enseignant.absences.saisie') }}">

                <div class="form-group">
                    <label>Élément</label>
                    <select name="element_id">
                        <option value="">-- Choisir --</option>
                        @isset($elements)
                            @foreach($elements as $element)
                                <option value="{{ $element->id }}" {{ request('element_id') == $element->id ? 'selected' : '' }}>
                                    {{ $element->nom }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                <div class="form-group">
                    <label>Type de séance</label>
                    <select name="type">
                        <option value="Cours" {{ request('type') == 'Cours' ? 'selected' : '' }}>Cours</option>
                        <option value="TD" {{ request('type') == 'TD' ? 'selected' : '' }}>TD</option>
                        <option value="TP" {{ request('type') == 'TP' ? 'selected' : '' }}>TP</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Date et heure</label>
                    <input type="datetime-local" name="date_heure" value="{{ request('date_heure') }}">
                </div>

                <div class="form-group">
                    <label>Niveau ID</label>
                    <input type="number" name="niveau_id" placeholder="Ex: 1" value="{{ request('niveau_id') }}">
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-users"></i> Charger les étudiants
                </button>
            </form>
        </div>

        <div class="card">
            <h3><i class="fa-solid fa-list"></i> Liste des étudiants</h3>

            @if(isset($etudiants) && count($etudiants) > 0)

                <form method="POST" action="{{ route('enseignant.absences.store') }}">
                    @csrf

                    <input type="hidden" name="element_id" value="{{ request('element_id') }}">
                    <input type="hidden" name="type" value="{{ request('type') }}">
                    <input type="hidden" name="date_heure" value="{{ request('date_heure') }}">

                    <table>
                        <thead>
                            <tr>
                                <th>Absent</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Massar</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($etudiants as $etudiant)
                            <tr>
                                <td>
                                    <input type="checkbox" name="etudiants[]" value="{{ $etudiant->id }}">
                                </td>
                                <td>{{ $etudiant->nom }}</td>
                                <td>{{ $etudiant->prenom }}</td>
                                <td>{{ $etudiant->massar ?? '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-check"></i> Valider les absences
                    </button>
                </form>

            @else
                <div class="empty">
                    <i class="fa-solid fa-users"></i>
                    <p>Chargez une classe pour voir les étudiants.</p>
                </div>
            @endif
        </div>

    </div>

</div>

</body>
</html>