<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur = null;
$succes = null;

$enseignants = $pdo->query('SELECT * FROM enseignants')->fetchAll();

// Ajouter
if (isset($_POST['alias'])) {
    $alias     = trim($_POST['alias']);
    $intitule  = trim($_POST['intitule']);
    $annee_acc = trim($_POST['annee_accreditation']);
    $annee_fin = trim($_POST['annee_fin_accreditation']);
    $coord_id  = $_POST['coordonnateur_id'] ?: null;

    try {
        $pdo->prepare('
            INSERT INTO filiere (alias, intitule, annee_accreditation, annee_fin_accreditation, coordonnateur_id)
            VALUES (?, ?, ?, ?, ?)
        ')->execute([$alias, $intitule, $annee_acc, $annee_fin, $coord_id]);
        $succes = 'Filière ajoutée avec succès !';
    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}

// Supprimer
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM filiere WHERE id = ?')->execute([$_GET['delete']]);
    header('Location: filieres.php');
    exit;
}

// Récupérer filières avec stats
$filieres = $pdo->query('
    SELECT f.*,
           e.nom_fr AS coord_nom, e.prenom_fr AS coord_prenom,
           COUNT(DISTINCT n.id) AS nb_niveaux,
           COUNT(DISTINCT i.etudiant_id) AS nb_etudiants
    FROM filiere f
    LEFT JOIN enseignants e ON f.coordonnateur_id = e.id
    LEFT JOIN niveau n ON n.filiere_id = f.id
    LEFT JOIN classes c ON c.niveau_id = n.id
    LEFT JOIN inscriptions i ON i.classe_id = c.id
    GROUP BY f.id
    ORDER BY f.alias
')->fetchAll();

$colors = ['info', 'success', 'warning', 'danger'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filières — ENSAH</title>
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
        .btn-primary { background: #5b6fd6; color: #fff; border: none; padding: 8px 18px; border-radius: 20px; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
        .btn-primary:hover { background: #4a5ec4; }
        .form-add { background: #fff; border-radius: 16px; padding: 1.5rem; border: 1px solid #eee; margin-bottom: 1.5rem; display: none; }
        .form-add.show { display: block; }
        .form-title { font-size: 15px; font-weight: 700; color: #0d1b3e; margin-bottom: 1rem; padding-bottom: 0.8rem; border-bottom: 1px solid #eee; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .field { margin-bottom: 0.8rem; }
        .field label { font-size: 11px; color: #555; font-weight: 500; display: block; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field input, .field select { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 9px 14px; font-size: 14px; outline: none; }
        .field input:focus, .field select:focus { border-color: #5b6fd6; }
        .btn-group { display: flex; justify-content: flex-end; gap: 8px; margin-top: 1rem; }
        .btn-cancel { background: #f0f2f8; color: #333; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; cursor: pointer; }
        .btn-save { background: #5b6fd6; color: #fff; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; cursor: pointer; }
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; }
        .filiere-card { background: #fff; border-radius: 16px; padding: 1rem 1.25rem; border: 1px solid #eee; margin-bottom: 10px; }
        .filiere-card:hover { border-color: #5b6fd6; }
        .filiere-inner { display: flex; justify-content: space-between; align-items: center; }
        .filiere-left { display: flex; align-items: center; gap: 12px; }
        .filiere-avatar { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; flex-shrink: 0; }
        .filiere-avatar.info { background: #eef1fd; color: #5b6fd6; }
        .filiere-avatar.success { background: #e8f5e9; color: #1D9E75; }
        .filiere-avatar.warning { background: #fff8e1; color: #EF9F27; }
        .filiere-avatar.danger { background: #fff5f5; color: #dc2626; }
        .badge { padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-info { background: #eef1fd; color: #5b6fd6; }
        .badge-success { background: #e8f5e9; color: #1D9E75; }
        .filiere-right { display: flex; align-items: center; gap: 20px; }
        .stat { text-align: center; }
        .stat-num { font-size: 18px; font-weight: 700; color: #0d1b3e; }
        .stat-label { font-size: 11px; color: #999; }
        .btn-edit { background: #eef1fd; color: #5b6fd6; border: none; padding: 6px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-delete { background: #fff5f5; color: #dc2626; border: none; padding: 6px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 13px; }
        .empty { text-align: center; padding: 3rem; color: #999; background: #fff; border-radius: 16px; border: 1px solid #eee; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-building" style="margin-right:8px;"></i>
        Filières
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Gestion des filières</h1>
            <p><?= count($filieres) ?> filière(s) enregistrée(s)</p>
        </div>
        <button class="btn-primary" onclick="toggleForm()">
            <i class="ti ti-plus"></i>
            Nouvelle filière
        </button>
    </div>

    <!-- Formulaire ajout -->
    <div class="form-add" id="form-add">
        <p class="form-title">
            <i class="ti ti-plus" style="color:#5b6fd6; margin-right:6px;"></i>
            Ajouter une filière
        </p>

        <?php if ($succes !== null): ?>
            <div class="succes"><?= htmlspecialchars($succes) ?></div>
        <?php endif; ?>
        <?php if ($erreur !== null): ?>
            <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="grid-2">
                <div class="field">
                    <label>Alias *</label>
                    <input type="text" name="alias" placeholder="ex: GI3-GL" required>
                </div>
                <div class="field">
                    <label>Intitulé *</label>
                    <input type="text" name="intitule" placeholder="ex: Génie Informatique" required>
                </div>
                <div class="field">
                    <label>Année accréditation *</label>
                    <input type="number" name="annee_accreditation" placeholder="2020" required>
                </div>
                <div class="field">
                    <label>Année fin accréditation *</label>
                    <input type="number" name="annee_fin_accreditation" placeholder="2026" required>
                </div>
            </div>
            <div class="field">
                <label>Coordonnateur</label>
                <select name="coordonnateur_id">
                    <option value="">-- Choisir --</option>
                    <?php foreach ($enseignants as $e): ?>
                        <option value="<?= $e['id'] ?>">
                            <?= htmlspecialchars($e['nom_fr'] . ' ' . $e['prenom_fr']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="btn-group">
                <button type="button" class="btn-cancel" onclick="toggleForm()">Annuler</button>
                <button type="submit" class="btn-save">
                    <i class="ti ti-check"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

    <!-- Liste filières -->
    <?php if (empty($filieres)): ?>
        <div class="empty">
            <i class="ti ti-building-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
            Aucune filière enregistrée
        </div>
    <?php else: ?>
        <?php foreach ($filieres as $i => $f): ?>
            <?php $color = $colors[$i % count($colors)]; ?>
            <div class="filiere-card">
                <div class="filiere-inner">
                    <div class="filiere-left">
                        <div class="filiere-avatar <?= $color ?>">
                            <?= strtoupper(substr($f['alias'], 0, 2)) ?>
                        </div>
                        <div>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <p style="font-size:15px; font-weight:700; color:#0d1b3e; margin:0;">
                                    <?= htmlspecialchars($f['alias']) ?>
                                </p>
                                <span class="badge badge-info">Active</span>
                            </div>
                            <p style="font-size:13px; color:#999; margin:2px 0 0;">
                                <?= htmlspecialchars($f['intitule']) ?>
                            </p>
                            <?php if ($f['coord_nom']): ?>
                                <p style="font-size:12px; color:#5b6fd6; margin:2px 0 0;">
                                    <i class="ti ti-user" style="font-size:12px;"></i>
                                    <?= htmlspecialchars($f['coord_nom'] . ' ' . $f['coord_prenom']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="filiere-right">
                        <div class="stat">
                            <p class="stat-num"><?= $f['nb_etudiants'] ?></p>
                            <p class="stat-label">étudiants</p>
                        </div>
                        <div class="stat">
                            <p class="stat-num"><?= $f['nb_niveaux'] ?></p>
                            <p class="stat-label">niveaux</p>
                        </div>
                        <div class="stat">
                            <p style="font-size:13px; color:#555; margin:0;"><?= $f['annee_accreditation'] ?> → <?= $f['annee_fin_accreditation'] ?></p>
                            <p class="stat-label">accréditation</p>
                        </div>
                        <div style="display:flex; gap:6px;">
                            <a href="modifier_filiere.php?id=<?= $f['id'] ?>" class="btn-edit">
                                <i class="ti ti-edit"></i>
                            </a>
                            <a href="?delete=<?= $f['id'] ?>" class="btn-delete"
                               onclick="return confirm('Supprimer cette filière ?')">
                                <i class="ti ti-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
function toggleForm() {
    const form = document.getElementById('form-add');
    form.classList.toggle('show');
}
<?php if ($succes || $erreur): ?>
document.getElementById('form-add').classList.add('show');
<?php endif; ?>
</script>

</body>
</html>