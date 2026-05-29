<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur = null;
$succes = null;

$filieres = $pdo->query('SELECT * FROM filiere ORDER BY alias')->fetchAll();

// Ajouter
if (isset($_POST['libelle'])) {
    $libelle   = trim($_POST['libelle']);
    $filiere_id = $_POST['filiere_id'];

    try {
        $pdo->prepare('
            INSERT INTO niveau (libelle, filiere_id)
            VALUES (?, ?)
        ')->execute([$libelle, $filiere_id]);
        $succes = 'Niveau ajouté avec succès !';
    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}

// Supprimer
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM niveau WHERE id = ?')->execute([$_GET['delete']]);
    header('Location: niveaux.php');
    exit;
}

// Récupérer niveaux avec filière
$niveaux = $pdo->query('
    SELECT n.*, f.alias AS filiere_alias, f.intitule AS filiere_intitule,
           COUNT(DISTINCT c.id) AS nb_classes
    FROM niveau n
    JOIN filiere f ON n.filiere_id = f.id
    LEFT JOIN classes c ON c.niveau_id = n.id
    GROUP BY n.id
    ORDER BY f.alias, n.libelle
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niveaux — ENSAH</title>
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
        .niveau-card { background: #fff; border-radius: 16px; padding: 1rem 1.25rem; border: 1px solid #eee; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        .niveau-card:hover { border-color: #5b6fd6; }
        .niveau-left { display: flex; align-items: center; gap: 12px; }
        .niveau-avatar { width: 40px; height: 40px; border-radius: 12px; background: #eef1fd; display: flex; align-items: center; justify-content: center; }
        .niveau-avatar i { font-size: 20px; color: #5b6fd6; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-filiere { background: #eef1fd; color: #5b6fd6; }
        .badge-classes { background: #e8f5e9; color: #1D9E75; }
        .niveau-right { display: flex; align-items: center; gap: 10px; }
        .btn-delete { background: #fff5f5; color: #dc2626; border: none; padding: 6px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; }
        .empty { text-align: center; padding: 3rem; color: #999; background: #fff; border-radius: 16px; border: 1px solid #eee; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-layers" style="margin-right:8px;"></i>
        Niveaux
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Gestion des niveaux</h1>
            <p><?= count($niveaux) ?> niveau(x) enregistré(s)</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('form-add').classList.toggle('show')">
            <i class="ti ti-plus"></i>
            Nouveau niveau
        </button>
    </div>

    <div class="form-add" id="form-add">
        <p class="form-title">
            <i class="ti ti-plus" style="color:#5b6fd6; margin-right:6px;"></i>
            Ajouter un niveau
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
                    <label>Libellé *</label>
                    <input type="text" name="libelle" placeholder="ex: 3ème Année" required>
                </div>
                <div class="field">
                    <label>Filière *</label>
                    <select name="filiere_id" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?= $f['id'] ?>">
                                <?= htmlspecialchars($f['alias'] . ' — ' . $f['intitule']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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

    <?php if (empty($niveaux)): ?>
        <div class="empty">
            <i class="ti ti-layers-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
            Aucun niveau enregistré
        </div>
    <?php else: ?>
        <?php foreach ($niveaux as $n): ?>
            <div class="niveau-card">
                <div class="niveau-left">
                    <div class="niveau-avatar">
                        <i class="ti ti-layers"></i>
                    </div>
                    <div>
                        <p style="font-size:15px; font-weight:700; color:#0d1b3e; margin:0;">
                            <?= htmlspecialchars($n['libelle']) ?>
                        </p>
                        <div style="display:flex; gap:6px; margin-top:4px;">
                            <span class="badge badge-filiere">
                                <?= htmlspecialchars($n['filiere_alias']) ?>
                            </span>
                            <span class="badge badge-classes">
                                <?= $n['nb_classes'] ?> classe(s)
                            </span>
                        </div>
                    </div>
                </div>
                <div class="niveau-right">
                    <a href="?delete=<?= $n['id'] ?>" class="btn-delete"
                       onclick="return confirm('Supprimer ce niveau ?')">
                        <i class="ti ti-trash"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php if ($succes || $erreur): ?>
<script>
document.getElementById('form-add').classList.add('show');
</script>
<?php endif; ?>

</body>
</html>