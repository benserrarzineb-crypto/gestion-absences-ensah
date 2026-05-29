<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Justifications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #111827;
        }

        .topbar {
            height: 70px;
            background: #5b67dc;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .brand {
            font-weight: bold;
            font-size: 18px;
        }

        .nav a, .logout {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.18);
            padding: 10px 16px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            margin-left: 8px;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .page-header {
            background: white;
            border-radius: 22px;
            padding: 28px 32px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 30px;
        }

        .page-header p {
            color: #6b7280;
            margin-bottom: 0;
        }

        .table-card {
            background: white;
            border-radius: 22px;
            padding: 25px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f3fb;
            padding: 16px 14px;
            text-align: left;
            color: #0f172a;
            font-size: 14px;
        }

        td {
            padding: 18px 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .attente {
            background: #fff7ed;
            color: #ea580c;
        }

        .acceptee {
            background: #dcfce7;
            color: #16a34a;
        }

        .refusee {
            background: #ffe4e6;
            color: #e11d48;
        }

        .btn-accept {
            background: #16a34a;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-refuse {
            background: #fff1f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 9px 13px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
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
        <h1><i class="fa-solid fa-file-circle-check"></i> Gestion des Justifications</h1>
        <p>Consulter et traiter les justifications envoyées par les étudiants.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Absence</th>
                    <th>Motif</th>
                    <th>Fichier</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            @forelse($justifications as $justification)
                <tr>
                    <td>
                        {{ $justification->etudiant->nom ?? 'Étudiant' }}<br>
                        {{ $justification->etudiant->prenom ?? '' }}
                    </td>

                    <td>
                        {{ $justification->absence->date_absence ?? $justification->absence->date ?? '-' }}
                    </td>

                    <td>{{ $justification->motif ?? '-' }}</td>

                    <td>
                        @if(!empty($justification->fichier))
                            <a href="{{ asset('storage/'.$justification->fichier) }}" target="_blank">
                                Voir fichier
                            </a>
                        @else
                            <span style="color:#94a3b8;">Aucun</span>
                        @endif
                    </td>

                    <td>
                        @if(($justification->etat ?? '') == 'acceptee')
                            <span class="badge acceptee">Acceptée</span>
                        @elseif(($justification->etat ?? '') == 'refusee')
                            <span class="badge refusee">Refusée</span>
                        @else
                            <span class="badge attente">En attente</span>
                        @endif
                    </td>

                    <td>
                        <form method="POST" action="{{ route('admin.justifications.traiter', $justification->id) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="etat" value="acceptee">
                            <button class="btn-accept">Accepter</button>
                        </form>

                        <form method="POST" action="{{ route('admin.justifications.traiter', $justification->id) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="etat" value="refusee">
                            <button class="btn-refuse">Refuser</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Aucune justification trouvée.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>