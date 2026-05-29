<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Absences</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{margin:0;font-family:Arial,sans-serif;background:#f4f6fb;color:#111827}
        .topbar{height:70px;background:#5b67dc;color:white;display:flex;align-items:center;justify-content:space-between;padding:0 35px}
        .brand{font-weight:bold;font-size:18px}
        .nav a,.logout{color:white;text-decoration:none;background:rgba(255,255,255,.18);padding:10px 16px;border-radius:12px;border:none;cursor:pointer;margin-left:8px}
        .container{max-width:1200px;margin:35px auto;padding:0 25px}

        .page-header{
            background:white;border-radius:22px;padding:28px 32px;margin-bottom:25px;
            display:flex;align-items:center;justify-content:space-between
        }
        .page-header h1{margin:0;font-size:30px;color:#020617}
        .page-header p{margin:8px 0 0;color:#6b7280}

        .btn-primary{background:#5b5ce2;color:white;padding:12px 20px;border-radius:14px;text-decoration:none;font-weight:bold;border:none}

        .filters{
            background:white;border-radius:22px;padding:22px;margin-bottom:25px;
            display:flex;gap:12px;align-items:center
        }
        .filters select,.filters button{
            height:44px;border-radius:12px;border:1px solid #d1d5db;background:white;
            padding:0 16px;font-size:14px
        }
        .filters button{cursor:pointer;font-weight:bold;color:#374151}

        .table-card{background:white;border-radius:22px;padding:25px;overflow-x:auto}
        table{width:100%;border-collapse:collapse}
        th{background:#f1f3fb;padding:16px 14px;text-align:left;color:#0f172a;font-size:14px}
        td{padding:18px 14px;border-bottom:1px solid #e5e7eb;font-size:14px;vertical-align:middle}

        .badge{padding:8px 12px;border-radius:20px;font-size:12px;font-weight:bold;display:inline-block}
        .badge-type{background:#eef2ff;color:#4f46e5}
        .badge-red{background:#ffe4e6;color:#e11d48}
        .badge-green{background:#dcfce7;color:#16a34a}
        .badge-gray{background:#f1f5f9;color:#475569}

        .actions-form{display:inline-flex;gap:6px;align-items:center}
        select{padding:8px 12px;border-radius:10px;border:1px solid #d1d5db;background:white}
        .btn-ok{background:#5b5ce2;color:white;border:none;padding:9px 13px;border-radius:10px;font-weight:bold;cursor:pointer}
        .btn-cancel{background:#fff1f2;color:#dc2626;border:1px solid #fecaca;padding:9px 13px;border-radius:10px;cursor:pointer}
        .empty{text-align:center;color:#94a3b8;padding:30px}
    </style>
</head>

<body>

<div class="topbar">
    <div class="brand">
        <i class="fa-solid fa-graduation-cap"></i> ENSAH — Gestion des absences
    </div>

    <div class="nav">
        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="{{ route('admin.comptes.index') }}"><i class="fa-solid fa-users"></i> Comptes</a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="container">

    <div class="page-header">
        <div>
            <h1><i class="fa-solid fa-calendar-xmark"></i> Gestion des Absences</h1>
            <p>Consulter, modifier et saisir les absences</p>
        </div>

        <a href="{{ route('admin.absences.saisie') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Saisie manuelle
        </a>
    </div>

    <form method="GET" class="filters">
        <select name="etat">
            <option value="">Tous les états</option>
            <option value="non_justifiee" {{ request('etat') == 'non_justifiee' ? 'selected' : '' }}>Non justifiée</option>
            <option value="justifiee" {{ request('etat') == 'justifiee' ? 'selected' : '' }}>Justifiée</option>
            <option value="annulee" {{ request('etat') == 'annulee' ? 'selected' : '' }}>Annulée</option>
        </select>

        <select name="annee">
            <option value="2025-2026" {{ request('annee') == '2025-2026' ? 'selected' : '' }}>2025-2026</option>
            <option value="2024-2025" {{ request('annee') == '2024-2025' ? 'selected' : '' }}>2024-2025</option>
        </select>

        <button type="submit"><i class="fa-solid fa-filter"></i> Filtrer</button>
    </form>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Élément</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>État</th>
                    <th>Justification</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            @forelse($absences as $absence)
                <tr>
                    <td>
                        {{ $absence->etudiant->nom ?? 'Étudiant' }}<br>
                        {{ $absence->etudiant->prenom ?? '' }}
                    </td>

                    <td>{{ $absence->element->nom ?? $absence->module->nom ?? '-' }}</td>

                    <td>
                        {{ $absence->date_absence ?? $absence->date ?? '-' }}<br>
                        {{ $absence->heure ?? $absence->created_at?->format('H:i') ?? '' }}
                    </td>

                    <td>
                        <span class="badge badge-type">{{ $absence->type ?? 'TD' }}</span>
                    </td>

                    <td>
                        @if(($absence->etat ?? '') == 'justifiee')
                            <span class="badge badge-green">Justifiée</span>
                        @elseif(($absence->etat ?? '') == 'annulee')
                            <span class="badge badge-gray">Annulée</span>
                        @else
                            <span class="badge badge-red">Non justifiée</span>
                        @endif
                    </td>

                    <td style="color:#94a3b8;">
                        {{ $absence->justification->motif ?? 'Aucune' }}
                    </td>

                    <td>
                        <form method="POST" action="{{ route('admin.absences.update', $absence->id) }}" class="actions-form">
                            @csrf
                            @method('PATCH')

                            <select name="etat">
                                <option value="non_justifiee" {{ ($absence->etat ?? '') == 'non_justifiee' ? 'selected' : '' }}>Non justifiée</option>
                                <option value="justifiee" {{ ($absence->etat ?? '') == 'justifiee' ? 'selected' : '' }}>Justifiée</option>
                                <option value="annulee" {{ ($absence->etat ?? '') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                            </select>

                            <button class="btn-ok" type="submit">OK</button>
                        </form>

                        <form method="POST" action="{{ route('admin.absences.annuler', $absence->id) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')

                            <button class="btn-cancel" type="submit" onclick="return confirm('Annuler cette absence ?')">
                                <i class="fa-solid fa-ban"></i> Annuler
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">Aucune absence trouvée.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>