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
        .container{max-width:1100px;margin:35px auto;padding:0 25px}
        .page-header{background:white;border-radius:22px;padding:28px 32px;margin-bottom:25px}
        .page-header h1{margin:0;font-size:30px}
        .page-header p{color:#6b7280;margin-bottom:0}
        .card{background:white;border-radius:22px;padding:28px;box-shadow:0 12px 30px rgba(0,0,0,.04)}
        .form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:22px}
        .form-group{display:flex;flex-direction:column}
        label{font-weight:bold;margin-bottom:8px;color:#374151}
        input,select{height:48px;border:1px solid #d1d5db;border-radius:14px;padding:0 14px;font-size:15px}
        input:focus,select:focus{outline:none;border-color:#5b67dc;box-shadow:0 0 0 3px rgba(91,103,220,.15)}
        .actions{margin-top:28px;display:flex;justify-content:space-between;align-items:center}
        .btn-primary{background:#5b67dc;color:white;border:none;padding:13px 22px;border-radius:14px;font-weight:bold;cursor:pointer;font-size:15px}
        .btn-secondary{background:#eef0ff;color:#5b67dc;text-decoration:none;padding:13px 22px;border-radius:14px;font-weight:bold}
        .select-inactive{background:#f3f4f6;color:#9ca3af;pointer-events:none}
        .seance-row{display:flex;align-items:center;gap:12px}
        .seance-row input{flex:1}
        .seance-sep{font-weight:bold;color:#6b7280;white-space:nowrap}

        /* Aperçu étudiants */
        .etudiants-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px;margin-bottom:22px}
        .etudiant-card{background:#f8fafc;border:2px solid #e2e8f0;border-radius:14px;padding:16px;display:flex;align-items:center;gap:12px}
        .etudiant-avatar{width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#5b67dc,#818cf8);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:16px;flex-shrink:0}
        .etudiant-name{font-size:13px;font-weight:600;color:#0f172a}
        .etudiant-massar{font-size:11px;color:#94a3b8}
        .info-box{background:#eef0ff;border:1px solid #c7d2fe;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#3730a3}
        .empty-box{text-align:center;padding:30px;color:#94a3b8}
        .cne-input{height:auto!important;padding:10px 14px!important;resize:vertical;min-height:60px}
    </style>
</head>

<body>

<div class="topbar">
    <div class="brand">
        <i class="fa-solid fa-graduation-cap"></i> ENSAH — Gestion des absences
    </div>
    <div class="nav">
        <a href="{{ route('admin.absences.index') }}"><i class="fa-solid fa-calendar-xmark"></i> Absences</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button class="logout"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</div>

<div class="container">

    <div class="page-header">
        <h1><i class="fa-solid fa-pen-to-square"></i> Saisie des absences</h1>
        <p>Choisir les informations de la séance pour marquer les absences.</p>
    </div>

    @if(!request()->has('cnes'))
    {{-- ══ FORMULAIRE ══ --}}
    <div class="card">
        <form method="GET" action="{{ route('admin.absences.saisie-preview') }}">

            <div class="form-grid">

                {{-- FILIÈRE --}}
                <div class="form-group">
                    <label>Filière</label>
                    <select name="filiere_id" id="filiere_id" onchange="updateNiveaux(this.value)">
                        <option value="">Sélectionner une filière</option>
                        <option value="9" {{ request('filiere_id') == '9' ? 'selected' : '' }}>AP — Années Préparatoires</option>
                        <option value="1" {{ request('filiere_id') == '1' ? 'selected' : '' }}>GI — Génie Informatique</option>
                        <option value="2" {{ request('filiere_id') == '2' ? 'selected' : '' }}>GC — Génie Civil</option>
                        <option value="3" {{ request('filiere_id') == '3' ? 'selected' : '' }}>GEER — Génie Énergétique et Énergies Renouvelables</option>
                        <option value="4" {{ request('filiere_id') == '4' ? 'selected' : '' }}>GEE — Génie de l'Eau et l'Environnement</option>
                        <option value="5" {{ request('filiere_id') == '5' ? 'selected' : '' }}>GM — Génie Mécanique</option>
                        <option value="6" {{ request('filiere_id') == '6' ? 'selected' : '' }}>ID — Ingénierie des Données</option>
                        <option value="7" {{ request('filiere_id') == '7' ? 'selected' : '' }}>TDIA — Transformation Digitale et Intelligence Artificielle</option>
                    </select>
                </div>

                {{-- NIVEAU --}}
                <div class="form-group">
                    <label>Niveau / Classe</label>
                    <select name="niveau_id" id="niveau_id" onchange="updateModules(this.value)" class="select-inactive">
                        <option value="">Sélectionner un niveau</option>
                    </select>
                </div>

                {{-- MODULE --}}
                <div class="form-group">
                    <label>Module</label>
                    <select name="module_id" id="module_id" class="select-inactive">
                        <option value="">Sélectionner un module</option>
                    </select>
                </div>

                {{-- TYPE --}}
                <div class="form-group">
                    <label>Type</label>
                    <select name="type">
                        <option value="CM" {{ request('type') == 'CM' ? 'selected' : '' }}>CM</option>
                        <option value="TD" {{ request('type') == 'TD' ? 'selected' : '' }}>TD</option>
                        <option value="TP" {{ request('type') == 'TP' ? 'selected' : '' }}>TP</option>
                    </select>
                </div>

                {{-- DATE --}}
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" value="{{ request('date') }}">
                </div>

                {{-- SÉANCE --}}
                <div class="form-group">
                    <label>Séance</label>
                    <div class="seance-row">
                        <input type="time" name="heure_debut" value="{{ request('heure_debut') }}">
                        <span class="seance-sep">→</span>
                        <input type="time" name="heure_fin" value="{{ request('heure_fin') }}">
                    </div>
                </div>

                {{-- CNE --}}
                <div class="form-group" style="grid-column:span 2">
                    <label>CNE / Massar des étudiants absents</label>
                    <textarea name="cnes" class="cne-input"
                        placeholder="Ex: J130012345, J130012346, J130012347"
                        style="border:1px solid #d1d5db;border-radius:14px;padding:12px 14px;font-size:15px;font-family:Arial;">{{ request('cnes') }}</textarea>
                    <small style="color:#9ca3af;font-size:12px;margin-top:4px;">Séparez les identifiants par des virgules</small>
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('admin.absences.index') }}" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i> Retour
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-eye"></i> Aperçu
                </button>
            </div>

        </form>
    </div>

    @else
    {{-- ══ APERÇU ÉTUDIANTS ══ --}}
    <div class="card">
        <div class="info-box">
            <i class="fas fa-info-circle"></i>
            Type : <strong>{{ request('type') }}</strong> —
            Date : <strong>{{ request('date') }}</strong> —
            Séance : <strong>{{ request('heure_debut') }} → {{ request('heure_fin') }}</strong>
        </div>

        @if($etudiants->isEmpty())
            <div class="empty-box">
                <i class="fas fa-user-slash" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                Aucun étudiant trouvé pour les CNE saisis.
            </div>
        @else
            <p style="font-weight:600;margin-bottom:16px;">
                {{ $etudiants->count() }} étudiant(s) trouvé(s) — vérifiez avant de confirmer :
            </p>

            <form method="POST" action="{{ route('admin.absences.saisie-confirm') }}">
                @csrf
                <input type="hidden" name="element_id" value="{{ request('module_id') }}">
                <input type="hidden" name="type_seance" value="{{ request('type') }}">
                <input type="hidden" name="date_absence" value="{{ request('date') }} {{ request('heure_debut') }}">

                <div class="etudiants-grid">
                    @foreach($etudiants as $etudiant)
                    <div class="etudiant-card">
                        <input type="checkbox" name="etudiant_ids[]"
                               value="{{ $etudiant->id }}" checked
                               style="width:17px;height:17px;accent-color:#5b67dc;flex-shrink:0;">
                        <div class="etudiant-avatar">
                            @if($etudiant->photo)
                                <img src="{{ asset('storage/'.$etudiant->photo) }}"
                                     style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
                            @else
                                {{ strtoupper(substr($etudiant->prenom_fr,0,1).substr($etudiant->nom_fr,0,1)) }}
                            @endif
                        </div>
                        <div>
                            <div class="etudiant-name">{{ $etudiant->prenom_fr }} {{ $etudiant->nom_fr }}</div>
                            <div class="etudiant-massar">{{ $etudiant->massar }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="actions">
                    <a href="{{ route('admin.absences.saisie') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-check"></i> Confirmer les absences
                    </button>
                </div>
            </form>
        @endif
    </div>
    @endif

</div>

<script>
    const niveauxParFiliere = {
        9: [{id:24,libelle:'AP1'},{id:25,libelle:'AP2'}],
        1: [{id:1,libelle:'GI1'},{id:2,libelle:'GI2'},{id:3,libelle:'GI3'}],
        2: [{id:4,libelle:'GC1'},{id:5,libelle:'GC2'},{id:6,libelle:'GC3'}],
        3: [{id:7,libelle:'GEER1'},{id:8,libelle:'GEER2'},{id:9,libelle:'GEER3'}],
        4: [{id:10,libelle:'GEE1'},{id:11,libelle:'GEE2'},{id:12,libelle:'GEE3'}],
        5: [{id:13,libelle:'GM1'},{id:14,libelle:'GM2'},{id:15,libelle:'GM3'}],
        6: [{id:16,libelle:'ID1'},{id:17,libelle:'ID2'},{id:18,libelle:'ID3'}],
        7: [{id:19,libelle:'TDIA1'},{id:20,libelle:'TDIA2'},{id:21,libelle:'TDIA3'}],
    };

    const savedNiveauId = "{{ request('niveau_id') }}";
    const savedModuleId = "{{ request('module_id') }}";

    function updateNiveaux(filiereId) {
        const niveauSelect = document.getElementById('niveau_id');
        const moduleSelect = document.getElementById('module_id');

        niveauSelect.innerHTML = '<option value="">Sélectionner un niveau</option>';
        moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
        niveauSelect.classList.add('select-inactive');
        moduleSelect.classList.add('select-inactive');

        if (!filiereId || !niveauxParFiliere[filiereId]) return;

        niveauxParFiliere[filiereId].forEach(n => {
            const selected = n.id == savedNiveauId ? 'selected' : '';
            niveauSelect.innerHTML += `<option value="${n.id}" ${selected}>${n.libelle}</option>`;
        });

        niveauSelect.classList.remove('select-inactive');

        // Auto-charger modules si niveau déjà sélectionné
        if (savedNiveauId) {
            updateModules(savedNiveauId);
        }
    }

    function updateModules(niveauId) {
        const moduleSelect = document.getElementById('module_id');

        moduleSelect.innerHTML = '<option value="">Chargement...</option>';
        moduleSelect.classList.add('select-inactive');

        if (!niveauId) {
            moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
            return;
        }

        fetch(`/admin/absences/modules-by-niveau?niveau_id=${niveauId}`)
            .then(res => res.json())
            .then(modules => {
                moduleSelect.innerHTML = '<option value="">Sélectionner un module</option>';
                modules.forEach(m => {
                    const selected = m.id == savedModuleId ? 'selected' : '';
                    moduleSelect.innerHTML += `<option value="${m.id}" ${selected}>${m.titre}</option>`;
                });
                moduleSelect.classList.remove('select-inactive');
            })
            .catch(() => {
                moduleSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                moduleSelect.classList.remove('select-inactive');
            });
    }

    window.onload = function () {
        const filiereId = document.getElementById('filiere_id').value;
        if (filiereId) {
            updateNiveaux(filiereId);
        }
    };
</script>

</body>
</html>