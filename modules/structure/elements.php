<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$erreur = null;
$succes = null;

$modules = $pdo->query('SELECT m.*, f.alias AS filiere_alias FROM modules m LEFT JOIN filiere f ON m.filiere_id = f.id ORDER BY f.alias, m.code')->fetchAll();

// Filtre par module
$module_id = isset($_GET['module_id']) ? $_GET['module_id'] : '';

// Ajouter
if (isset($_POST['titre'])) {
    $code      = trim($_POST['code']);
    $titre     = trim($_POST['titre']);
    $mod_id    = $_POST['module_id'];

    try {
        $pdo->prepare('
            INSERT INTO elements (code, titre, module_id)
            VALUES (?, ?, ?)
        ')->execute([$code, $titre, $mod_id]);
        $succes = 'Élément ajouté avec succès !';
    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}

// Supprimer
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM elements WHERE id = ?')->execute([$_GET['delete']]);
    header('Location: elements.php' . ($module_id ? '?module_id=' . $module_id : ''));
    exit;
}

// Récupérer éléments
if ($module_id) {
    $stmt = $pdo->prepare('
        SELECT e.*, m.titre AS module_titre, m.code AS module_code, f.alias AS filiere_alias
        FROM elements e
        JOIN modules m ON e.module_id = m.id
        LEFT JOIN filiere f ON m.filiere_id = f.id
        WHERE e.module_id = ?
        ORDER BY e.code
    ');
    $stmt->execute([$module_id]);
} else {
    $stmt = $pdo->query('
        SELECT e.*, m.titre AS module_titre, m.code AS module_code, f.alias AS filiere_alias
        FROM elements e
        JOIN modules m ON e.module_id = m.id
        LEFT JOIN filiere f ON m.filiere_id = f.id
        ORDER BY f.alias, m.code, e.code
    ');
}
$elements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éléments — ENSAH</title>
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
        .filter-bar { background: #fff; border-radius: 16px; padding: 1rem 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem; }
        .filter-bar select { border: 1.5px solid #e8e8e8; border-radius: 20px; padding: 8px 16px; font-size: 13px; outline: none; }
        .filter-bar select:focus { border-color: #5b6fd6; }
        .table-wrap { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 12px 16px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 12px 16px; font-size: 13px; color: #333; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-module { background: #eef1fd; color: #5b6fd6; }
        .badge-filiere { background: #fff8e1; color: #EF9F27; }
        .btn-delete { background: #fff5f5; color: #dc2626; border: none; padding: 5px 10px; border-radius: 10px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .empty { text-align: center; padding: 3rem; color: #999; }
        .stats { font-size: 13px; color: #999; margin-bottom: 0.8rem; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-list" style="margin-right:8px;"></i>
        Éléments
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Gestion des éléments</h1>
            <p><?= count($elements) ?> élément(s) enregistré(s)</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('form-add').classList.toggle('show')">
            <i class="ti ti-plus"></i>
            Nouvel élément
        </button>
    </div>

    <div class="form-add" id="form-add">
        <p class="form-title">
            <i class="ti ti-plus" style="color:#5b6fd6; margin-right:6px;"></i>
            Ajouter un élément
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
                    <label>Code *</label>
                    <input type="text" name="code" placeholder="ex: INF301-E1" required>
                </div>
                <div class="field">
                    <label>Titre *</label>
                    <input type="text" name="titre" placeholder="ex: Algèbre relationnelle" required>
                </div>
                <div class="field">
                    <label>Module *</label>
                    <select name="module_id" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($modules as $m): ?>
                            <option value="<?= $m['id'] ?>"
                                <?= $module_id == $m['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['titre']) ?>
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

    <!-- Filtre -->
    <form method="GET" action="">
        <div class="filter-bar">
            <i class="ti ti-filter" style="font-size:18px; color:#999;"></i>
            <select name="module_id" onchange="this.form.submit()">
                <option value="">Tous les modules</option>
                <?php foreach ($modules as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $module_id == $m['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['code'] . ' — ' . $m['titre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Titre</th>
                    <th>Module</th>
                    <th>Filière</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($elements)): ?>
                    <tr>
                        <td colspan="5" class="empty">
                            <i class="ti ti-list-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                            Aucun élément enregistré
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($elements as $el): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($el['code']) ?></strong></td>
                            <td><?= htmlspecialchars($el['titre']) ?></td>
                            <td>
                                <span class="badge badge-module">
                                    <?= htmlspecialchars($el['module_code']) ?>
                                </span>
                                <?= htmlspecialchars($el['module_titre']) ?>
                            </td>
                            <td>
                                <?php if ($el['filiere_alias']): ?>
                                    <span class="badge badge-filiere"><?= htmlspecialchars($el['filiere_alias']) ?></span>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <a href="?delete=<?= $el['id'] ?><?= $module_id ? '&module_id=' . $module_id : '' ?>"
                                   class="btn-delete"
                                   onclick="return confirm('Supprimer cet élément ?')">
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