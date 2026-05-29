<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demandes de permission</title>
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
        .card{background:white;border-radius:22px;padding:25px;box-shadow:0 12px 30px rgba(0,0,0,.05);overflow-x:auto}
        table{width:100%;border-collapse:collapse}
        th{background:#f1f3fb;padding:16px 14px;text-align:left;color:#0f172a;font-size:14px}
        td{padding:18px 14px;border-bottom:1px solid #e5e7eb;font-size:14px}
        .badge{padding:8px 12px;border-radius:20px;font-size:12px;font-weight:bold}
        .attente{background:#fff7ed;color:#ea580c}
        .acceptee{background:#dcfce7;color:#16a34a}
        .refusee{background:#ffe4e6;color:#e11d48}
        .btn-accept{background:#16a34a;color:white;border:none;padding:9px 13px;border-radius:10px;font-weight:bold;cursor:pointer}
        .btn-refuse{background:#fff1f2;color:#dc2626;border:1px solid #fecaca;padding:9px 13px;border-radius:10px;font-weight:bold;cursor:pointer}
        .empty{background:#e0f7ff;color:#036578;border:1px solid #90e0ef;border-radius:14px;padding:18px}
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
        <h1><i class="fa-solid fa-envelope-open-text"></i> Demandes de permission</h1>
        <p>Consulter et traiter les demandes de permission des étudiants.</p>
    </div>

    @if(($permissions ?? collect())->count() == 0)
        <div class="empty">
            Aucune demande en attente.
        </div>
    @else
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Date</th>
                        <th>Motif</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($permissions as $permission)
                    <tr>
                        <td>
                            {{ $permission->etudiant->nom ?? 'Étudiant' }}<br>
                            {{ $permission->etudiant->prenom ?? '' }}
                        </td>

                        <td>{{ $permission->date ?? $permission->created_at ?? '-' }}</td>

                        <td>{{ $permission->motif ?? '-' }}</td>

                        <td>
                            @if(($permission->etat ?? '') == 'acceptee')
                                <span class="badge acceptee">Acceptée</span>
                            @elseif(($permission->etat ?? '') == 'refusee')
                                <span class="badge refusee">Refusée</span>
                            @else
                                <span class="badge attente">En attente</span>
                            @endif
                        </td>

                        <td>
                            <form method="POST" action="{{ route('enseignant.permissions.traiter', $permission->id) }}" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="etat" value="acceptee">
                                <button class="btn-accept">Accepter</button>
                            </form>

                            <form method="POST" action="{{ route('enseignant.permissions.traiter', $permission->id) }}" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="etat" value="refusee">
                                <button class="btn-refuse">Refuser</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>

</body>
</html>