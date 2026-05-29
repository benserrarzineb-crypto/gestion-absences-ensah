<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Réclamations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f4f6fb; color:#111827; }

        .topbar {
            height:70px; background:#5b67dc; color:white;
            display:flex; align-items:center; justify-content:space-between;
            padding:0 35px;
        }

        .brand { font-weight:bold; font-size:18px; }

        .nav a, .logout {
            color:white; text-decoration:none; background:rgba(255,255,255,0.18);
            padding:10px 16px; border-radius:12px; border:none;
            cursor:pointer; margin-left:8px;
        }

        .container { max-width:1200px; margin:35px auto; padding:0 25px; }

        .page-header {
            background:white; border-radius:22px; padding:28px 32px;
            margin-bottom:25px;
        }

        .page-header h1 { margin:0; font-size:30px; }
        .page-header p { color:#6b7280; margin-bottom:0; }

        .table-card {
            background:white; border-radius:22px; padding:25px;
            overflow-x:auto;
        }

        table { width:100%; border-collapse:collapse; }

        th {
            background:#f1f3fb; padding:16px 14px; text-align:left;
            color:#0f172a; font-size:14px;
        }

        td {
            padding:18px 14px; border-bottom:1px solid #e5e7eb;
            font-size:14px; vertical-align:top;
        }

        textarea {
            width:100%; min-height:70px; border:1px solid #d1d5db;
            border-radius:12px; padding:10px; resize:vertical;
            font-family:Arial,sans-serif;
        }

        .badge {
            padding:8px 12px; border-radius:20px;
            font-size:12px; font-weight:bold; display:inline-block;
        }

        .attente { background:#fff7ed; color:#ea580c; }
        .traitee { background:#dcfce7; color:#16a34a; }

        .btn-reply {
            background:#5b5ce2; color:white; border:none;
            padding:9px 13px; border-radius:10px;
            font-weight:bold; cursor:pointer; margin-top:8px;
        }

        .empty {
            text-align:center; color:#94a3b8; padding:30px;
        }
    </style>
</head>

<body>

<div class="topbar">
    <div class="brand">
        <i class="fa-solid fa-graduation-cap"></i> ENSAH — Gestion des absences
    </div>

    <div class="nav">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <a href="{{ route('admin.absences.index') }}">
            <i class="fa-solid fa-calendar-xmark"></i> Absences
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
        <h1><i class="fa-solid fa-circle-exclamation"></i> Gestion des Réclamations</h1>
        <p>Consulter les réclamations des étudiants et envoyer une réponse.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Sujet</th>
                    <th>Message</th>
                    <th>État</th>
                    <th>Réponse</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($reclamations as $reclamation)
                <tr>
                    <td>
                        {{ $reclamation->etudiant->nom ?? 'Étudiant' }}<br>
                        {{ $reclamation->etudiant->prenom ?? '' }}
                    </td>

                    <td>{{ $reclamation->sujet ?? '-' }}</td>

                    <td>{{ $reclamation->message ?? '-' }}</td>

                    <td>
                        @if(!empty($reclamation->reponse))
                            <span class="badge traitee">Traitée</span>
                        @else
                            <span class="badge attente">En attente</span>
                        @endif
                    </td>

                    <td>
                        {{ $reclamation->reponse ?? 'Aucune réponse' }}
                    </td>

                    <td>
                        <form method="POST" action="{{ route('admin.reclamations.repondre', $reclamation->id) }}">
                            @csrf
                            <textarea name="reponse" placeholder="Écrire une réponse...">{{ old('reponse', $reclamation->reponse ?? '') }}</textarea>

                            <button type="submit" class="btn-reply">
                                <i class="fa-solid fa-paper-plane"></i> Répondre
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Aucune réclamation trouvée.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>