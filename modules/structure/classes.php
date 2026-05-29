<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur = null;
$succes = null;

$niveaux  = $pdo->query('SELECT n.*, f.alias AS filiere_alias FROM niveau n JOIN filiere f ON n.filiere_id = f.id ORDER BY f.alias, n.libelle')->fetchAll();

// Ajouter
if (isset($_POST['intitule'])) {
    $intitule  = trim($_POST['intitule']);
    $niveau_id = $_POST['niveau_id'];
    $annee     = trim($_POST['annee']);

    try {
        $pdo->prepare('
            INSERT INTO classes (intitule, niveau_id, annee)
            VALUES (?, ?, ?)
        ')->execute([$intitule, $niveau_id, $annee]);
        $succes = 'Classe ajoutée avec succès !';
    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}

// Supprimer
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM classes WHERE id = ?')->execute([$_GET['delete']]);
    header('Location: classes.php');
    exit;
}

// Récupérer classes avec stats
$classes = $pdo->query('
    SELECT c.*, n.libelle AS niveau_libelle, f.alias AS filiere_alias,
           COUNT(DISTINCT i.etudiant_id) AS nb_etudiants
    FROM classes c
    JOIN niveau n ON c.niveau_id = n.id
    JOIN filiere f ON n.filiere_id = f.id
    LEFT JOIN inscriptions i ON i.classe_id = c.id
    GROUP BY c.id
    ORDER BY f.alias, n.libelle, c.intitule
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 16px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 20px; color: #0d1b3e; }
        .page-header p { font-size: 13px; color: #999; margin-top: 4px; }
        .btn-primary { background: #5b6fd6; color: #fff; border: none; padding: 8px 18px; border-radius: 20px; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary:hover { background: #4a5ec4; }
        .form-add { background: #fff; border-radius: 16px; padding: 1.5rem; border: 1px solid #eee; margin-bottom: 1.5rem; display: none; }
        .form-add.show { display: block; }
        .form-title { font-size: 15px; font-weight: 700; color: #0d1b3e; margin-bottom: 1rem; padding-bottom: 0.8rem; border-bottom: 1px solid #eee; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
        .field { margin-bottom: 0.8rem; }
        .field label { font-size: 11px; color: #555; font-weight: 500; display: block; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field input, .field select { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 9px 14px; font-size: 14px; outline: none; }
        .field input:focus, .field select:focus { border-color: #5b6fd6; }
        .btn-group { display: flex; justify-content: flex-end; gap: 8px; margin-top: 1rem; }
        .btn-cancel { background: #f0f2f8; color: #333; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; cursor: pointer; }
        .btn-save { background: #5b6fd6; color: #fff; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; cursor: pointer; }
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; }
        .grid-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 12px; }
        .classe-card { background: #fff; border-radius: 16px; padding: 1.25rem; border: 1px solid #eee; }
        .classe-card:hover { border-color: #5b6fd6; }
        .classe-icon { width: 48px; height: 48px; border-radius: 12px; background: #eef1fd; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
        .classe-icon i { font-size: 24px; color: #5b6fd6; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-filiere { background: #eef1fd; color: #5b6fd6; }
        .badge-niveau { background: #fff8e1; color: #EF9F27; }
        .stat-row { display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee; }
        .btn-delete { background: #fff5f5; color: #dc2626; border: none; padding: 6px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .btn-view { background: #eef1fd; color: #5b6fd6; border: none; padding: 6px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .empty { text-align: center; padding: 3rem; color: #999; background: #fff; border-radius: 16px; border: 1px solid #eee; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-chalkboard" style="margin-right:8px;"></i>
        Classes
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Gestion des classes</h1>
            <p><?= count($classes) ?> classe(s) enregistrée(s)</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('form-add').classList.toggle('show')">
            <i class="ti ti-plus"></i>
            Nouvelle classe
        </button>
    </div>

    <div class="form-add" id="form-add">
        <p class="form-title">
            <i class="ti ti-plus" style="color:#5b6fd6; margin-right:6px;"></i>
            Ajouter une classe
        </p>

        <?php if ($succes !== null): ?>
            <div class="succes"><?= htmlspecialchars($succes) ?></div>
        <?php endif; ?>
        <?php if ($erreur !== null): ?>
            <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="grid-3">
                <div class="field">
                    <label>Intitulé *</label>
                    <input type="text" name="intitule" placeholder="ex: GI3-GL" required>
                </div>
                <div class="field">
                    <label>Niveau *</label>
                    <select name="niveau_id" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($niveaux as $n): ?>
                            <option value="<?= $n['id'] ?>">
                                <?= htmlspecialchars($n['filiere_alias'] . ' — ' . $n['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Année *</label>
                    <input type="text" name="annee" placeholder="ex: 2025/2026" value="2025/2026" required>
                </div>
            </div>
            <div class="btn-group">
                <button type="button" class="btn-cancel"
                    onclick="document.getElementById('form-add').classList.remove('show')">
                    Annuler
                </button>
                <button type="submit" class="btn-save">
                    <i class="ti ti-check"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

    <?php if (empty($classes)): ?>
        <div class="empty">
            <i class="ti ti-chalkboard-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
            Aucune classe enregistrée
        </div>
    <?php else: ?>
        <div class="grid-cards">
            <?php foreach ($classes as $c): ?>
                <div class="classe-card">
                    <div class="classe-icon">
                        <i class="ti ti-chalkboard"></i>
                    </div>
                    <p style="font-size:16px; font-weight:700; color:#0d1b3e; margin:0 0 6px;">
                        <?= htmlspecialchars($c['intitule']) ?>
                    </p>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <span class="badge badge-filiere"><?= htmlspecialchars($c['filiere_alias']) ?></span>
                        <span class="badge badge-niveau"><?= htmlspecialchars($c['niveau_libelle']) ?></span>
                    </div>
                    <div class="stat-row">
                        <div>
                            <p style="font-size:18px; font-weight:700; color:#0d1b3e; margin:0;">
                                <?= $c['nb_etudiants'] ?>
                            </p>
                            <p style="font-size:11px; color:#999; margin:0;">étudiants</p>
                        </div>
                        <p style="font-size:12px; color:#999;"><?= htmlspecialchars($c['annee']) ?></p>
                        <div style="display:flex; gap:6px;">
                            <a href="../../modules/etudiants/liste.php?classe_id=<?= $c['id'] ?>" class="btn-view">
                                <i class="ti ti-users"></i>
                            </a>
                            <a href="?delete=<?= $c['id'] ?>" class="btn-delete"
                               onclick="return confirm('Supprimer cette classe ?')">
                                <i class="ti ti-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php if ($succes || $erreur): ?>
<script>
document.getElementById('form-add').classList.add('show');
</script>
<?php endif; ?>

</body>
</html>