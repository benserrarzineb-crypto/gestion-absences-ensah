<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Logs actions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body{margin:0;font-family:Arial,sans-serif;background:#f4f6fb;color:#111827}
        .topbar{height:70px;background:#5b67dc;color:white;display:flex;align-items:center;justify-content:space-between;padding:0 35px}
        .brand{font-weight:bold;font-size:18px}
        .nav a,.logout{color:white;text-decoration:none;background:rgba(255,255,255,.18);padding:10px 16px;border-radius:12px;border:none;cursor:pointer;margin-left:8px}
        .container{max-width:1200px;margin:35px auto;padding:0 25px}
        .page-header{background:white;border-radius:22px;padding:28px 32px;margin-bottom:25px}
        .page-header h1{margin:0;font-size:30px}
        .page-header p{color:#6b7280;margin-bottom:0}
        .table-card{background:white;border-radius:22px;padding:25px;overflow-x:auto}
        table{width:100%;border-collapse:collapse}
        th{background:#f1f3fb;padding:16px 14px;text-align:left;color:#0f172a;font-size:14px}
        td{padding:18px 14px;border-bottom:1px solid #e5e7eb;font-size:14px}
        .badge{padding:8px 12px;border-radius:20px;font-size:12px;font-weight:bold;background:#eef2ff;color:#4f46e5}
        .empty{text-align:center;color:#94a3b8;padding:30px}
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand"><i class="fa-solid fa-graduation-cap"></i> ENSAH — Gestion des absences</div>
    <div class="nav">
        <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="{{ route('admin.logs.connexions') }}"><i class="fa-solid fa-clock-rotate-left"></i> Connexions</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="container">
    <div class="page-header">
        <h1><i class="fa-solid fa-list-check"></i> Logs actions</h1>
        <p>Historique des actions effectuées par l’utilisateur.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Détails</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->user->name ?? $log->user->login ?? $log->login ?? '-' }}</td>
                    <td><span class="badge">{{ $log->action ?? '-' }}</span></td>
                    <td>{{ $log->details ?? $log->description ?? '-' }}</td>
                    <td>{{ $log->created_at ?? $log->date ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">Aucune action trouvée.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>