<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{margin:0;font-family:Arial,sans-serif;background:#f4f6fb;color:#111827}
        .topbar{height:70px;background:#5b67dc;color:white;display:flex;align-items:center;justify-content:space-between;padding:0 35px}
        .brand{font-weight:bold;font-size:18px}
        .nav a,.logout{color:white;text-decoration:none;background:rgba(255,255,255,.18);padding:10px 16px;border-radius:12px;border:none;cursor:pointer;margin-left:8px}
        .container{max-width:950px;margin:35px auto;padding:0 25px}
        .header{background:white;border-radius:22px;padding:28px 32px;margin-bottom:25px;box-shadow:0 12px 30px rgba(0,0,0,.05)}
        .header h1{margin:0;font-size:28px}
        .header p{color:#6b7280;margin-bottom:0}
        .card{background:white;border-radius:22px;padding:30px;box-shadow:0 12px 30px rgba(0,0,0,.05);margin-bottom:25px}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .form-group{display:flex;flex-direction:column}
        label{font-weight:bold;margin-bottom:8px;color:#374151}
        input,select{height:48px;border:1px solid #d1d5db;border-radius:14px;padding:0 14px;font-size:15px}
        input:focus,select:focus{outline:none;border-color:#5b67dc;box-shadow:0 0 0 3px rgba(91,103,220,.15)}
        .btn-primary{background:#5b67dc;color:white;border:none;padding:13px 22px;border-radius:14px;font-weight:bold;cursor:pointer;font-size:15px}
        .btn-secondary{background:#eef0ff;color:#5b67dc;text-decoration:none;padding:13px 22px;border-radius:14px;font-weight:bold}
        .actions{margin-top:25px;display:flex;justify-content:space-between;align-items:center}
        .result{margin-top:25px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:18px;padding:20px;display:none}
        .result h3{margin-top:0}
        .info-line{margin:8px 0;color:#374151}
        .success{background:#dcfce7;color:#166534;padding:12px 16px;border-radius:14px;margin-bottom:20px}
        .error{background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:14px;margin-bottom:20px}
        @media(max-width:700px){.form-grid{grid-template-columns:1fr}.actions{flex-direction:column;gap:12px;align-items:stretch}}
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

    <div class="header">
        <h1><i class="fa-solid fa-user-plus"></i> Créer un compte</h1>
        <p>Rechercher une personne existante puis créer automatiquement son compte.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">

        <div class="form-grid">
            <div class="form-group">
                <label>Type de personne</label>
                <select id="role">
                    <option value="etudiant">Étudiant</option>
                    <option value="enseignant">Enseignant</option>
                </select>
            </div>

            <div class="form-group">
                <label id="searchLabel">Code Massar</label>
                <input type="text" id="searchValue" placeholder="Ex : AB123456">
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('admin.comptes.index') }}" class="btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>

            <button type="button" class="btn-primary" onclick="rechercherPersonne()">
                <i class="fa-solid fa-magnifying-glass"></i> Rechercher
            </button>
        </div>

        <div id="resultBox" class="result">
            <h3><i class="fa-solid fa-user-check"></i> Personne trouvée</h3>

            <div class="info-line"><strong>Nom :</strong> <span id="nom"></span></div>
            <div class="info-line"><strong>Prénom :</strong> <span id="prenom"></span></div>
            <div class="info-line"><strong>Email :</strong> <span id="email"></span></div>

            <form method="POST" action="{{ route('admin.comptes.store') }}">
                @csrf

                <input type="hidden" name="role" id="formRole">
                <input type="hidden" name="personne_id" id="personneId">

                <div style="margin-top:20px;">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-check"></i> Créer le compte automatiquement
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<script>
    const roleSelect = document.getElementById('role');
    const searchLabel = document.getElementById('searchLabel');
    const searchValue = document.getElementById('searchValue');

    roleSelect.addEventListener('change', function () {
        document.getElementById('resultBox').style.display = 'none';

        if (this.value === 'etudiant') {
            searchLabel.textContent = 'Code Massar';
            searchValue.placeholder = 'Ex : AB123456';
        } else {
            searchLabel.textContent = 'CIN';
            searchValue.placeholder = 'Ex : JA12345';
        }
    });

    function rechercherPersonne() {
        let role = roleSelect.value;
        let value = searchValue.value.trim();

        if (!value) {
            alert('Veuillez saisir une valeur de recherche.');
            return;
        }

        let url = '';
        if (role === 'etudiant') {
            url = "{{ route('admin.comptes.rechercher-etudiant') }}?massar=" + encodeURIComponent(value);
        } else {
            url = "{{ route('admin.comptes.rechercher-enseignant') }}?cin=" + encodeURIComponent(value);
        }

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Personne non trouvée ou compte déjà existant.');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('resultBox').style.display = 'block';

                document.getElementById('nom').textContent = data.nom_fr ?? data.nom ?? '-';
                document.getElementById('prenom').textContent = data.prenom_fr ?? data.prenom ?? '-';
                document.getElementById('email').textContent = data.email ?? '-';

                document.getElementById('formRole').value = role;
                document.getElementById('personneId').value = data.id;
            })
            .catch(error => {
                document.getElementById('resultBox').style.display = 'none';
                alert(error.message);
            });
    }
</script>

</body>
</html>