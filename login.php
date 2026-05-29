<?php
session_start();
require_once 'includes/connexion.php';
require_once 'includes/auth.php';

$pdo = $GLOBALS['pdo'];

if (est_connecte()) {
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}

$erreur = null;

if (isset($_POST['login']) && isset($_POST['password'])) {
    $login    = trim($_POST['login']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE login = ? AND enabled = 1');
    $stmt->execute([$login]);
    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify($password, $utilisateur['mot_de_passe'])) {
        if ($utilisateur['locked'] == 1) {
            $erreur = 'Compte verrouillé. Contactez l\'administrateur.';
        } else {
            $pdo->prepare('UPDATE utilisateurs SET tentatives = 0 WHERE id = ?')
                ->execute([$utilisateur['id']]);
            connecter_utilisateur($utilisateur);
            switch ($utilisateur['role']) {
                case 'admin':
                    header('Location: ' . BASE_URL . 'modules/dashboard.php');
                    break;
                case 'enseignant':
                    header('Location: ' . BASE_URL . 'modules/absences/saisie.php');
                    break;
                case 'etudiant':
                    header('Location: ' . BASE_URL . 'modules/etudiants/profil.php');
                    break;
            }
            exit;
        }
    } else {
        if ($utilisateur) {
            $tentatives = $utilisateur['tentatives'] + 1;
            if ($tentatives >= TENTATIVES_MAX) {
                $pdo->prepare('UPDATE utilisateurs SET locked = 1 WHERE id = ?')
                    ->execute([$utilisateur['id']]);
                $erreur = 'Compte verrouillé après ' . TENTATIVES_MAX . ' tentatives.';
            } else {
                $pdo->prepare('UPDATE utilisateurs SET tentatives = ? WHERE id = ?')
                    ->execute([$tentatives, $utilisateur['id']]);
                $erreur = 'Login ou mot de passe incorrect.';
            }
        } else {
            $erreur = 'Login ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f8;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .wrap {
            display: flex;
            width: 860px;
            min-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(91,111,214,0.15);
        }
        .left {
            background: #5b6fd6;
            width: 42%;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .logo-row { display: flex; align-items: center; gap: 10px; }
        .logo-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center;
        }
        .logo-icon i { font-size: 22px; color: #fff; }
        .logo-text p:first-child { color: #fff; font-size: 16px; font-weight: 700; letter-spacing: 1px; }
        .logo-text p:last-child { color: rgba(255,255,255,0.5); font-size: 10px; letter-spacing: 0.5px; }
        .left-middle { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .left-middle h2 { color: #fff; font-size: 26px; font-weight: 700; line-height: 1.4; margin-bottom: 14px; }
        .left-middle h2 span { color: rgba(255,255,255,0.85); font-style: italic; }
        .divider { width: 40px; height: 2px; background: rgba(255,255,255,0.35); border-radius: 2px; margin-bottom: 14px; }
        .left-middle p { color: rgba(255,255,255,0.65); font-size: 13px; line-height: 1.8; }
        .left-bottom { color: rgba(255,255,255,0.35); font-size: 11px; text-align: center; }
        .right {
            background: #fff;
            width: 58%;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .badge-top {
            display: inline-flex; align-items: center; gap: 6px;
            background: #eef1fd; color: #5b6fd6;
            font-size: 11px; padding: 5px 14px;
            border-radius: 20px; margin-bottom: 1.2rem;
            font-weight: 500; width: fit-content;
        }
        .right h1 { font-size: 26px; font-weight: 700; color: #0d1b3e; line-height: 1.3; margin-bottom: 6px; }
        .right h1 span { color: #5b6fd6; font-style: italic; }
        .right > p { font-size: 12px; color: #999; margin-bottom: 1.5rem; line-height: 1.6; }
        .erreur {
            background: #fff5f5;
            border: 1px solid #fca5a5;
            border-radius: 10px;
            padding: 10px 16px;
            margin-bottom: 1rem;
            font-size: 13px;
            color: #dc2626;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .field { margin-bottom: 1rem; }
        .field input {
            width: 100%;
            border: 1.5px solid #e8e8e8;
            border-radius: 30px;
            padding: 13px 20px;
            font-size: 14px;
            color: #111;
            background: #fff;
            outline: none;
            transition: border-color 0.2s;
        }
        .field input:focus { border-color: #5b6fd6; }
        .field input::placeholder { color: #bbb; }
        .field-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }
        .field-header label { font-size: 13px; color: #333; font-weight: 500; }
        .oublie { font-size: 12px; color: #5b6fd6; cursor: pointer; text-decoration: none; }
        .oublie:hover { text-decoration: underline; }
        .remember { display: flex; align-items: center; gap: 8px; margin-bottom: 1rem; }
        .remember input[type="checkbox"] { width: 16px; height: 16px; accent-color: #5b6fd6; cursor: pointer; }
        .remember label { font-size: 13px; color: #555; cursor: pointer; }
        .btn-login {
            width: 100%; padding: 14px;
            background: #5b6fd6; color: #fff;
            border: none; border-radius: 30px;
            font-size: 15px; font-weight: 500;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-login:hover { background: #4a5ec4; }
        .roles-label { font-size: 11px; color: #bbb; text-align: center; margin: 1rem 0 0.8rem; }
        .roles { display: flex; gap: 8px; margin-bottom: 1.2rem; }
        .role-box {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            flex: 1;
        }
        .role-box i { font-size: 20px; }
        .role-box p { font-size: 11px; color: #333; margin-top: 5px; font-weight: 500; }
        .footer { font-size: 10px; color: #ccc; text-align: center; }
    </style>
</head>
<body>
<div class="wrap">

    <div class="left">
        <div class="logo-row">
            <div class="logo-icon"><i class="ti ti-school"></i></div>
            <div class="logo-text">
                <p>ENSAH</p>
                <p>AL HOCEIMA</p>
            </div>
        </div>
        <div class="left-middle">
            <h2>Gestion des<br><span>absences</span></h2>
            <div class="divider"></div>
            <p>École Nationale des<br>Sciences Appliquées<br>Al Hoceima</p>
        </div>
        <p class="left-bottom">Année universitaire 2025 / 2026</p>
    </div>

    <div class="right">
        <div class="badge-top">
            <i class="ti ti-lock" style="font-size:12px;"></i>
            Espace sécurisé ENSAH
        </div>
        <h1>Bonjour,<br><span>reconnectez-vous.</span></h1>
        <p>Accédez à votre espace en saisissant vos identifiants institutionnels.</p>

        <?php if ($erreur !== null): ?>
            <div class="erreur">
                <i class="ti ti-alert-circle" style="font-size:16px;"></i>
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="field">
                <div class="field-header">
                    <label>Login</label>
                </div>
                <input type="text" name="login" placeholder="Entrer votre nom d'utilisateur..." required autofocus>
            </div>
            <div class="field">
                <div class="field-header">
                    <label>Mot de passe</label>
                    <a href="#" class="oublie">Oublié ?</a>
                </div>
                <input type="password" name="password" placeholder="Saisir votre mot de passe" required>
            </div>
            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Se rappeler de moi</label>
            </div>
            <button type="submit" class="btn-login">Se connecter</button>
        </form>

        <p class="roles-label">Accès selon votre rôle</p>
        <div class="roles">
            <div class="role-box">
                <i class="ti ti-shield" style="color:#0C447C;"></i>
                <p>Administrateur</p>
            </div>
            <div class="role-box">
                <i class="ti ti-chalkboard" style="color:#1D9E75;"></i>
                <p>Enseignant</p>
            </div>
            <div class="role-box">
                <i class="ti ti-user-graduate" style="color:#EF9F27;"></i>
                <p>Étudiant</p>
            </div>
        </div>
        <p class="footer">© 2025–2026 ENSAH Al Hoceima — Tous droits réservés</p>
    </div>

</div>
</body>
</html>