<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des comptes</title>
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
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .header {
            background: white;
            border-radius: 22px;
            padding: 28px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .btn-primary {
            background: #5b67dc;
            color: white;
            padding: 12px 18px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            background: white;
            border-radius: 22px;
            padding: 25px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f3fb;
            color: #374151;
            text-align: left;
            padding: 14px;
            font-size: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }

        .admin { background: #ef4444; }
        .enseignant { background: #f59e0b; }
        .etudiant { background: #06b6d4; }
        .active { background: #16a34a; }

        .btn-warning {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-reset {
            background: #06b6d4;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 10px;
            cursor: pointer;
        }

        select {
            padding: 8px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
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

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="container">

    <div class="header">
        <h1><i class="fa-solid fa-users"></i> Gestion des comptes</h1>

        <a href="{{ route('admin.comptes.create') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Nouveau compte
        </a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Login</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name ?? $user->login }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        <span class="badge {{ $user->role }}">
                            {{ $user->role }}
                        </span>
                    </td>

                    <td>
                        <span class="badge active">Actif</span>
                    </td>

                    <td>
                        <form method="POST" action="{{ route('admin.comptes.toggle', $user->id) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button class="btn-warning">Désactiver</button>
                        </form>

                        <form method="POST" action="{{ route('admin.comptes.reset-password', $user->id) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button class="btn-reset">
                                <i class="fa-solid fa-key"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.comptes.change-role', $user->id) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')

                            <select name="role" onchange="this.form.submit()">
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="enseignant" {{ $user->role == 'enseignant' ? 'selected' : '' }}>Enseignant</option>
                                <option value="etudiant" {{ $user->role == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                            </select>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>

</body>
</html>