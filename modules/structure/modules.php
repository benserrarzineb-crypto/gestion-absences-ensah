<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur = null;
$succes = null;

$niveaux  = $pdo->query('SELECT n.*, f.alias AS filiere_alias FROM niveau n JOIN filiere f ON n.filiere_id = f.id ORDER BY f.alias, n.libelle')->fetchAll();
$filieres = $pdo->query('SELECT * FROM filiere ORDER BY alias')->fetchAll();

// Ajouter
if (isset($_POST['titre'])) {
    $code      = trim($_POST['code']);
    $titre     = trim($_POST['titre']);
    $niveau_id = $_POST['niveau_id'];
    $filiere_id = $_POST['filiere_id'];

    try {
        $pdo->prepare('
            INSERT INTO modules (code, titre, niveau_id, filiere_id)
            VALUES (?, ?, ?, ?)
        ')->execute([$code, $titre, $niveau_id, $filiere_id]);
        $succes = 'Module ajouté avec succès !';
    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}

// Supprimer
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM modules WHERE id = ?')->execute([$_GET['delete']]);
    header('Location: modules.php');
    exit;
}

// Récupérer modules
$modules = $pdo->query('
    SELECT m.*, n.libelle AS niveau_libelle, f.alias AS filiere_alias,
           COUNT(DISTINCT e.id) AS nb_elements
    FROM modules m
    LEFT JOIN niveau n ON m.niveau_id = n.id
    LEFT JOIN filiere f ON m.filiere_id = f.id
    LEFT JOIN elements e ON e.module_id = m.id
    GROUP BY m.id
    ORDER BY f.alias, m.code
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modules — ENSAH</title>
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
        .table-wrap { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 12px 16px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 12px 16px; font-size: 13px; color: #333; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-filiere { background: #eef1fd; color: #5b6fd6; }
        .badge-niveau { background: #fff8e1; color: #EF9F27; }
        .badge-elements { background: #e8f5e9; color: #1D9E75; }
        .btn-elements { background: #eef1fd; color: #5b6fd6; border: none; padding: 5px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .btn-delete { background: #fff5f5; color: #dc2626; border: none; padding: 5px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .empty { text-align: center; padding: 3rem; color: #999; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-book" style="margin-right:8px;"></i>
        Modules
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Gestion des modules</h1>
            <p><?= count($modules) ?> module(s) enregistré(s)</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('form-add').classList.toggle('show')">
            <i class="ti ti-plus"></i>
            Nouveau module
        </button>
    </div>

    <div class="form-add" id="form-add">
        <p class="form-title">
            <i class="ti ti-plus" style="color:#5b6fd6; margin-right:6px;"></i>
            Ajouter un module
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
                    <label>Code *</label>
                    <input type="text" name="code" placeholder="ex: INF301" required>
                </div>
                <div class="field">
                    <label>Titre *</label>
                    <input type="text" name="titre" placeholder="ex: Base de données" required>
                </div>
                <div class="field">
                    <label>Niveau</label>
                    <select name="niveau_id">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($niveaux as $n): ?>
                            <option value="<?= $n['id'] ?>">
                                <?= htmlspecialchars($n['filiere_alias'] . ' — ' . $n['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Filière</label>
                    <select name="filiere_id">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?= $f['id'] ?>">
                                <?= htmlspecialchars($f['intitule']) ?>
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

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Titre</th>
                    <th>Filière</th>
                    <th>Niveau</th>
                    <th>Éléments</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($modules)): ?>
                    <tr>
                        <td colspan="6" class="empty">
                            <i class="ti ti-book-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                            Aucun module enregistré
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($modules as $m): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['code']) ?></strong></td>
                            <td><?= htmlspecialchars($m['titre']) ?></td>
                            <td>
                                <?php if ($m['filiere_alias']): ?>
                                    <span class="badge badge-filiere"><?= htmlspecialchars($m['filiere_alias']) ?></span>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <?php if ($m['niveau_libelle']): ?>
                                    <span class="badge badge-niveau"><?= htmlspecialchars($m['niveau_libelle']) ?></span>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-elements"><?= $m['nb_elements'] ?> élément(s)</span>
                            </td>
                            <td style="display:flex; gap:6px;">
                                <a href="elements.php?module_id=<?= $m['id'] ?>" class="btn-elements">
                                    <i class="ti ti-list"></i> Éléments
                                </a>
                                <a href="?delete=<?= $m['id'] ?>" class="btn-delete"
                                   onclick="return confirm('Supprimer ce module ?')">
                                    <i class="ti ti-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php if ($succes || $erreur): ?>
<script>
document.getElementById('form-add').classList.add('show');
</script>
<?php endif; ?>

</body>
</html>