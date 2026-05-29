<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENSAH — Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue:       #5b6ef5;
            --blue-dark:  #4a5ce0;
            --blue-light: #6e80ff;
            --panel-bg:   #5b6ef5;
            --white:      #ffffff;
            --gray-50:    #f8f9fc;
            --gray-100:   #eef0f6;
            --gray-200:   #dde1ee;
            --gray-400:   #9aa0b8;
            --gray-600:   #5a6075;
            --gray-900:   #1a1d2e;
        }

        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background: #e8eaf2;
            overflow: hidden;
        }

        /* ── OUTER CARD ── */
        .page {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            display: grid;
            grid-template-columns: 380px 1fr;
            width: 100%;
            max-width: 860px;
            min-height: 540px;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(91,110,245,0.18), 0 4px 20px rgba(0,0,0,0.08);
        }

        /* ══════════════════════════════
           LEFT — Blue panel
        ══════════════════════════════ */
        .panel {
            background: var(--panel-bg);
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        /* Subtle wavy shape bottom-right */
        .panel::after {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 60px solid rgba(255,255,255,0.06);
            bottom: -80px; right: -80px;
        }
        .panel::before {
            content: '';
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            border: 40px solid rgba(255,255,255,0.05);
            top: 60px; right: -40px;
        }

        /* Brand / Logo */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 44px; height: 44px;
            background: rgba(255,255,255,0.18);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.55);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* Main heading in panel */
        .panel-body {
            position: relative;
            z-index: 2;
        }

        .panel-title {
            font-size: 30px;
            font-weight: 700;
            color: white;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .panel-title em {
            font-style: italic;
            font-weight: 400;
            display: block;
        }

        .panel-divider {
            width: 36px; height: 3px;
            background: rgba(255,255,255,0.45);
            border-radius: 2px;
            margin: 18px 0 20px;
        }

        .panel-desc {
            font-size: 12.5px;
            color: rgba(255,255,255,0.6);
            line-height: 1.7;
        }

        /* Year badge */
        .panel-year {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            position: relative;
            z-index: 2;
            letter-spacing: 0.3px;
        }

        /* ══════════════════════════════
           RIGHT — Form side
        ══════════════════════════════ */
        .form-side {
            background: white;
            padding: 44px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Secure badge */
        .secure-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
            border-radius: 20px;
            padding: 5px 13px;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 26px;
            width: fit-content;
        }

        .secure-badge svg {
            width: 12px; height: 12px;
            color: var(--gray-400);
        }

        /* Heading */
        .form-title {
            font-size: 26px;
            font-weight: 600;
            color: var(--gray-900);
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .form-title-accent {
            color: var(--blue);
            font-style: italic;
            font-weight: 600;
        }

        .form-desc {
            font-size: 12.5px;
            color: var(--gray-400);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* Fields */
        .field { margin-bottom: 18px; }

        .field-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 7px;
        }

        .field-label span {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--gray-600);
        }

        .field-label a {
            font-size: 12px;
            color: var(--gray-400);
            text-decoration: none;
            transition: color 0.2s;
        }
        .field-label a:hover { color: var(--blue); }

        .field-input {
            width: 100%;
            height: 46px;
            padding: 0 16px;
            border: 1.5px solid var(--gray-100);
            border-radius: 50px;
            font-size: 13.5px;
            font-family: 'Poppins', sans-serif;
            color: var(--gray-900);
            background: var(--gray-50);
            outline: none;
            transition: all 0.2s;
        }

        .field-input::placeholder { color: var(--gray-400); font-size: 13px; }

        .field-input:focus {
            background: white;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(91,110,245,0.1);
        }

        /* Remember */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .remember-row input[type="checkbox"] {
            appearance: none;
            width: 17px; height: 17px;
            border: 1.5px solid var(--gray-200);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            flex-shrink: 0;
        }

        .remember-row input:checked {
            background: var(--blue);
            border-color: var(--blue);
        }

        .remember-row input:checked::after {
            content: '';
            position: absolute;
            left: 4px; top: 2px;
            width: 5px; height: 9px;
            border: 2px solid white;
            border-top: none;
            border-left: none;
            transform: rotate(45deg);
        }

        .remember-row label {
            font-size: 12.5px;
            color: var(--gray-600);
            cursor: pointer;
            user-select: none;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            height: 50px;
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 14.5px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.25s;
            letter-spacing: 0.2px;
        }

        .btn-submit:hover {
            background: var(--blue-dark);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(91,110,245,0.35);
        }

        .btn-submit:active { transform: translateY(0); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0 16px;
        }

        .div-line { flex: 1; height: 1px; background: var(--gray-100); }

        .div-text {
            font-size: 11.5px;
            color: var(--gray-400);
            white-space: nowrap;
        }

        /* Role chips */
        .roles {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .role-chip {
            border: 1.5px solid var(--gray-100);
            border-radius: 12px;
            padding: 12px 8px;
            text-align: center;
            transition: all 0.2s;
            cursor: default;
        }

        .role-chip:hover {
            border-color: var(--blue);
            background: rgba(91,110,245,0.04);
        }

        .role-chip-icon {
            font-size: 18px;
            margin-bottom: 5px;
            display: block;
        }

        .role-chip-name {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-600);
        }

        /* Footer */
        .form-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: var(--gray-400);
        }

        /* Error */
        .error-alert {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 10px;
            padding: 11px 14px;
            margin-bottom: 18px;
            font-size: 12.5px;
            color: #be123c;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
<div class="page">
    <div class="card">

        <!-- ══ LEFT PANEL ══ -->
        <div class="panel">
            <!-- Logo -->
            <div class="brand">
                <div class="brand-icon">🎓</div>
                <div>
                    <div class="brand-name">ENSAH</div>
                    <div class="brand-sub">Al Hoceima</div>
                </div>
            </div>

            <!-- Title -->
            <div class="panel-body">
                <div class="panel-title">
                    Gestion des
                    <em>absences</em>
                </div>
                <div class="panel-divider"></div>
                <div class="panel-desc">
                    École Nationale des<br>
                    Sciences Appliquées<br>
                    Al Hoceima
                </div>
            </div>

            <!-- Year -->
            <div class="panel-year">Année universitaire 2025 / 2026</div>
        </div>

        <!-- ══ FORM SIDE ══ -->
        <div class="form-side">

            <!-- Secure badge -->
            <div class="secure-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Espace sécurisé ENSAH
            </div>

            <div class="form-title">
                Bonjour,<br>
                <span class="form-title-accent">reconnectez-vous.</span>
            </div>
            <div class="form-desc">
                Accédez à votre espace en saisissant vos identifiants institutionnels.
            </div>

            @if($errors->any())
            <div class="error-alert">
                ⚠️ {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <div class="field-label">
                        <span>Login</span>
                    </div>
                    <input type="text" name="email" class="field-input"
                           placeholder="Entrer votre nom d'utilisateur..."
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="field">
                    <div class="field-label">
                        <span>Mot de passe</span>
                        <a href="#">Oublié ?</a>
                    </div>
                    <input type="password" name="password" class="field-input"
                           placeholder="Saisir votre mot de passe" required>
                </div>

                <div class="remember-row">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Se rappeler de moi</label>
                </div>

                <button type="submit" class="btn-submit">Se connecter</button>
            </form>

            <div class="divider">
                <div class="div-line"></div>
                <div class="div-text">Accès selon votre rôle</div>
                <div class="div-line"></div>
            </div>

            <div class="roles">
                <div class="role-chip">
                    <span class="role-chip-icon">🛡️</span>
                    <div class="role-chip-name">Administrateur</div>
                </div>
                <div class="role-chip">
                    <span class="role-chip-icon">🖥️</span>
                    <div class="role-chip-name">Enseignant</div>
                </div>
                <div class="role-chip">
                    <span class="role-chip-icon" style="font-weight:700;font-size:13px;padding-top:4px;display:block;">Étudiant</span>
                    <div class="role-chip-name" style="margin-top:2px;"></div>
                </div>
            </div>

            <div class="form-footer">
                © 2025–2026 ENSAH Al Hoceima — Tous droits réservés
            </div>
        </div>

    </div>
</div>
</body>
</html>