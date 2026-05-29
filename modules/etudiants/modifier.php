<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur = null;
$succes = null;

// Récupérer l'ID depuis l'URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: liste.php');
    exit;
}

// Récupérer l'étudiant
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ? AND deleted_at IS NULL');
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: liste.php');
    exit;
}

// Récupérer les classes
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();

// Récupérer la classe actuelle
$stmt2 = $pdo->prepare('SELECT classe_id FROM inscriptions WHERE etudiant_id = ? ORDER BY id DESC LIMIT 1');
$stmt2->execute([$id]);
$inscription = $stmt2->fetch();
$classe_actuelle = $inscription ? $inscription['classe_id'] : null;

// Formulaire soumis
if (isset($_POST['nom_fr'])) {

    $nom_fr    = trim($_POST['nom_fr']);
    $prenom_fr = trim($_POST['prenom_fr']);
    $nom_ar    = trim($_POST['nom_ar']);
    $prenom_ar = trim($_POST['prenom_ar']);
    $massar    = trim($_POST['massar']);
    $cin       = trim($_POST['cin']);
    $email     = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $naissance = trim($_POST['date_naissance']);
    $classe_id = trim($_POST['classe_id']);

    try {
        // Modifier l'étudiant
        $pdo->prepare('
            UPDATE etudiants SET
            nom_fr = ?, prenom_fr = ?, nom_ar = ?, prenom_ar = ?,
            massar = ?, cin = ?, email = ?, telephone = ?,
            date_naissance = ?, updated_at = NOW()
            WHERE id = ?
        ')->execute([
            $nom_fr, $prenom_fr, $nom_ar, $prenom_ar,
            $massar, $cin, $email, $telephone,
            $naissance, $id
        ]);

        // Modifier la classe
        if ($classe_id) {
            $pdo->prepare('
                UPDATE inscriptions SET classe_id = ?
                WHERE etudiant_id = ?
            ')->execute([$classe_id, $id]);
        }

        // Traçabilité
        $pdo->prepare('
            INSERT INTO tracabilite (utilisateur_id, action, table_modifiee, nouvelle_valeur)
            VALUES (?, ?, ?, ?)
        ')->execute([
            $_SESSION['utilisateur_id'],
            'MODIFICATION_ETUDIANT',
            'etudiants',
            $nom_fr . ' ' . $prenom_fr
        ]);

        $succes = 'Étudiant modifié avec succès !';

    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier étudiant — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 16px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }
        .container { max-width: 800px; margin: 2rem auto; padding: 0 1.5rem; }
        .card { background: #fff; border-radius: 16px; padding: 2rem; border: 1px solid #eee; }
        .card-title { font-size: 18px; font-weight: 700; color: #0d1b3e; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #eee; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .field { margin-bottom: 1rem; }
        .field label { font-size: 12px; color: #333; font-weight: 500; display: block; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field input, .field select { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 10px 14px; font-size: 14px; color: #111; background: #fff; outline: none; }
        .field input:focus, .field select:focus { border-color: #5b6fd6; }
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; display: flex; align-items: center; gap: 8px; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; display: flex; align-items: center; gap: 8px; }
        .btn-group { display: flex; justify-content: flex-end; gap: 10px; margin-top: 1.5rem; }
        .btn-cancel { background: #f0f2f8; color: #333; border: none; padding: 10px 20px; border-radius: 20px; font-size: 14px; cursor: pointer; text-decoration: none; }
        .btn-save { background: #5b6fd6; color: #fff; border: none; padding: 10px 20px; border-radius: 20px; font-size: 14px; cursor: pointer; }
        .btn-save:hover { background: #4a5ec4; }
        .section-label { font-size: 13px; color: #5b6fd6; font-weight: 600; margin: 1.2rem 0 0.8rem; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-edit" style="margin-right:8px;"></i>
        Modifier étudiant
    </span>
    <a href="liste.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">
    <div class="card">
        <p class="card-title">
            <i class="ti ti-edit" style="margin-right:8px; color:#5b6fd6;"></i>
            Modifier : <?= htmlspecialchars($etudiant['nom_fr']) ?> <?= htmlspecialchars($etudiant['prenom_fr']) ?>
        </p>

        <?php if ($succes !== null): ?>
            <div class="succes">
                <i class="ti ti-check" style="font-size:16px;"></i>
                <?= htmlspecialchars($succes) ?>
            </div>
        <?php endif; ?>

        <?php if ($erreur !== null): ?>
            <div class="erreur">
                <i class="ti ti-alert-circle" style="font-size:16px;"></i>
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <p class="section-label">Informations en français</p>
            <div class="grid-2">
                <div class="field">
                    <label>Nom (FR) *</label>
                    <input type="text" name="nom_fr" value="<?= htmlspecialchars($etudiant['nom_fr']) ?>" required>
                </div>
                <div class="field">
                    <label>Prénom (FR) *</label>
                    <input type="text" name="prenom_fr" value="<?= htmlspecialchars($etudiant['prenom_fr']) ?>" required>
                </div>
            </div>

            <p class="section-label">Informations en arabe</p>
            <div class="grid-2">
                <div class="field">
                    <label>Nom (AR)</label>
                    <input type="text" name="nom_ar" value="<?= htmlspecialchars($etudiant['nom_ar'] ?? '') ?>" dir="rtl">
                </div>
                <div class="field">
                    <label>Prénom (AR)</label>
                    <input type="text" name="prenom_ar" value="<?= htmlspecialchars($etudiant['prenom_ar'] ?? '') ?>" dir="rtl">
                </div>
            </div>

            <p class="section-label">Identifiants</p>
            <div class="grid-2">
                <div class="field">
                    <label>Massar *</label>
                    <input type="text" name="massar" value="<?= htmlspecialchars($etudiant['massar']) ?>" required>
                </div>
                <div class="field">
                    <label>CIN *</label>
                    <input type="text" name="cin" value="<?= htmlspecialchars($etudiant['cin']) ?>" required>
                </div>
            </div>

            <p class="section-label">Contact</p>
            <div class="grid-2">
                <div class="field">
                    <label>Email *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required>
                </div>
                <div class="field">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" value="<?= htmlspecialchars($etudiant['telephone'] ?? '') ?>">
                </div>
            </div>

            <p class="section-label">Autres informations</p>
            <div class="grid-2">
                <div class="field">
                    <label>Date de naissance</label>
                    <input type="date" name="date_naissance" value="<?= htmlspecialchars($etudiant['date_naissance'] ?? '') ?>">
                </div>
                <div class="field">
                    <label>Classe</label>
                    <select name="classe_id">
                        <option value="">-- Choisir une classe --</option>
                        <?php foreach ($classes as $classe): ?>
                            <option value="<?= $classe['id'] ?>"
                                <?= $classe_actuelle == $classe['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($classe['intitule']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="btn-group">
                <a href="liste.php" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-save">
                    <i class="ti ti-check" style="font-size:14px;"></i>
                    Enregistrer
                </button>
            </div>

        </form>
    </div>
</div>

</body>
</html>