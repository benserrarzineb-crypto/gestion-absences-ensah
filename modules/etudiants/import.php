<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur   = null;
$succes   = null;
$importes = 0;
$erreurs  = [];

$classes = $pdo->query('SELECT * FROM classes ORDER BY intitule')->fetchAll();

if (isset($_FILES['csv']['name']) && !empty($_FILES['csv']['name'])) {
    $classe_id = $_POST['classe_id'] ?? null;
    $fichier   = $_FILES['csv']['tmp_name'];

    if (($handle = fopen($fichier, 'r')) !== false) {
        // Ignorer entête
        fgetcsv($handle, 1000, ',');

        while (($ligne = fgetcsv($handle, 1000, ',')) !== false) {
            if (count($ligne) < 5) continue;

            $nom_fr    = trim($ligne[0]);
            $prenom_fr = trim($ligne[1]);
            $massar    = trim($ligne[2]);
            $cin       = trim($ligne[3]);
            $email     = trim($ligne[4]);
            $telephone = trim($ligne[5] ?? '');
            $naissance = trim($ligne[6] ?? '');

            try {
                $pdo->prepare('
                    INSERT INTO etudiants
                    (nom_fr, prenom_fr, massar, cin, email, telephone, date_naissance)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ')->execute([
                    $nom_fr, $prenom_fr, $massar, $cin,
                    $email, $telephone,
                    $naissance ?: null
                ]);

                $etudiant_id = $pdo->lastInsertId();

                // Inscrire dans la classe
                if ($classe_id) {
                    $pdo->prepare('
                        INSERT INTO inscriptions (etudiant_id, classe_id, annee)
                        VALUES (?, ?, ?)
                    ')->execute([$etudiant_id, $classe_id, '2025/2026']);
                }

                $importes++;
            } catch (PDOException $e) {
                $erreurs[] = "Ligne ignorée ($massar) : " . $e->getMessage();
            }
        }
        fclose($handle);
        $succes = "$importes étudiant(s) importé(s) avec succès !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import étudiants — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 15px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }
        .container { max-width: 700px; margin: 1.5rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 16px; padding: 1.5rem; border: 1px solid #eee; margin-bottom: 1rem; }
        .card-title { font-size: 15px; font-weight: 700; color: #0d1b3e; margin-bottom: 1rem; padding-bottom: 0.8rem; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 8px; }
        .field { margin-bottom: 1rem; }
        .field label { font-size: 11px; color: #555; font-weight: 500; display: block; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field input, .field select { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 10px 14px; font-size: 14px; outline: none; }
        .field input:focus, .field select:focus { border-color: #5b6fd6; }
        .btn-save { width: 100%; background: #5b6fd6; color: #fff; border: none; padding: 12px; border-radius: 20px; font-size: 14px; cursor: pointer; margin-top: 0.5rem; }
        .btn-save:hover { background: #4a5ec4; }
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; }
        .info { background: #eef1fd; border: 1px solid #c5cdf6; border-radius: 10px; padding: 12px 16px; margin-bottom: 1rem; font-size: 13px; color: #5b6fd6; }
        .info code { background: #fff; padding: 2px 6px; border-radius: 4px; font-size: 12px; }
        .erreur-list { margin-top: 8px; padding-left: 1rem; }
        .erreur-list li { font-size: 12px; margin-bottom: 4px; }
        .btn-download { display: inline-flex; align-items: center; gap: 6px; background: #e8f5e9; color: #1D9E75; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; cursor: pointer; text-decoration: none; margin-top: 8px; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-upload" style="margin-right:6px;"></i>
        Import étudiants CSV
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</nav>

<div class="container">

    <?php if ($succes): ?>
        <div class="succes">
            <i class="ti ti-check"></i> <?= htmlspecialchars($succes) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
        <div class="erreur">
            <i class="ti ti-alert-circle"></i>
            Certaines lignes ont été ignorées :
            <ul class="erreur-list">
                <?php foreach ($erreurs as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <p class="card-title">
            <i class="ti ti-upload" style="color:#5b6fd6;"></i>
            Importer depuis CSV
        </p>

        <div class="info">
            <i class="ti ti-info-circle"></i>
            Format attendu (séparateur virgule) :
            <br><br>
            <code>nom_fr, prenom_fr, massar, cin, email, telephone, date_naissance</code>
            <br><br>
            La première ligne (entête) sera ignorée.
            <br><br>
            <a href="modele.csv" class="btn-download">
                <i class="ti ti-download"></i>
                Télécharger le modèle CSV
            </a>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="field">
                <label>Fichier CSV *</label>
                <input type="file" name="csv" accept=".csv" required>
            </div>
            <div class="field">
                <label>Affecter à une classe</label>
                <select name="classe_id">
                    <option value="">-- Choisir une classe --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>">
                            <?= htmlspecialchars($c['intitule']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn-save">
                <i class="ti ti-upload" style="font-size:14px;"></i>
                Importer
            </button>
        </form>
    </div>

</div>

</body>
</html>