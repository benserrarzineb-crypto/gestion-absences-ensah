<?php
session_start();
require_once '../../includes/auth.php';
require_login();

$etudiants = [];
$search    = '';

if (isset($_POST['search'])) {
    $search = trim($_POST['search']);

    $stmt = $pdo->prepare('
        SELECT e.*, c.intitule AS classe
        FROM etudiants e
        LEFT JOIN inscriptions i ON e.id = i.etudiant_id
        LEFT JOIN classes c ON i.classe_id = c.id
        WHERE e.deleted_at IS NULL
        AND (
            e.nom_fr    LIKE ? OR
            e.prenom_fr LIKE ? OR
            e.massar    LIKE ? OR
            e.cin       LIKE ? OR
            e.email     LIKE ?
        )
        ORDER BY e.nom_fr
    ');
    $stmt->execute([
        "%$search%", "%$search%", "%$search%",
        "%$search%", "%$search%"
    ]);
    $etudiants = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 16px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .search-box { background: #fff; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .search-box h2 { font-size: 16px; color: #0d1b3e; margin-bottom: 1rem; }
        .search-row { display: flex; gap: 1rem; align-items: center; }
        .search-row input { flex: 1; border: 1.5px solid #e8e8e8; border-radius: 30px; padding: 12px 20px; font-size: 14px; outline: none; }
        .search-row input:focus { border-color: #5b6fd6; }
        .btn-search { background: #5b6fd6; color: #fff; border: none; padding: 12px 24px; border-radius: 30px; font-size: 14px; cursor: pointer; }
        .btn-search:hover { background: #4a5ec4; }
        .stats { font-size: 13px; color: #999; margin-bottom: 0.8rem; }
        .table-wrap { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 12px 16px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 12px 16px; font-size: 13px; color: #333; }
        .btn-edit { background: #eef1fd; color: #5b6fd6; border: none; padding: 5px 12px; border-radius: 10px; font-size: 12px; text-decoration: none; }
        .empty { text-align: center; padding: 3rem; color: #999; font-size: 14px; }
        .hint { font-size: 12px; color: #bbb; margin-top: 8px; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-search" style="margin-right:8px;"></i>
        Recherche étudiants
    </span>
    <a href="liste.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="search-box">
        <h2>Rechercher un étudiant</h2>
        <form method="POST">
            <div class="search-row">
                <input type="text" name="search"
                    placeholder="Nom, Prénom, Massar, CIN ou Email..."
                    value="<?= htmlspecialchars($search) ?>"
                    autofocus required>
                <button type="submit" class="btn-search">
                    <i class="ti ti-search" style="font-size:14px;"></i>
                    Rechercher
                </button>
            </div>
            <p class="hint">Vous pouvez rechercher par nom, prénom, Massar, CIN ou email</p>
        </form>
    </div>

    <?php if (!empty($search)): ?>
        <p class="stats"><?= count($etudiants) ?> résultat(s) pour "<?= htmlspecialchars($search) ?>"</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Massar</th>
                        <th>CIN</th>
                        <th>Email</th>
                        <th>Classe</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($etudiants)): ?>
                        <tr>
                            <td colspan="7" class="empty">
                                <i class="ti ti-search-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                                Aucun étudiant trouvé pour "<?= htmlspecialchars($search) ?>"
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($etudiants as $e): ?>
                            <tr>
                                <td><?= $e['id'] ?></td>
                                <td><?= htmlspecialchars($e['nom_fr']) ?> <?= htmlspecialchars($e['prenom_fr']) ?></td>
                                <td><?= htmlspecialchars($e['massar']) ?></td>
                                <td><?= htmlspecialchars($e['cin']) ?></td>
                                <td><?= htmlspecialchars($e['email']) ?></td>
                                <td><?= htmlspecialchars($e['classe'] ?? '—') ?></td>
                                <td>
                                    <a href="modifier.php?id=<?= $e['id'] ?>" class="btn-edit">
                                        <i class="ti ti-edit"></i>
                                        Modifier
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

</body>
</html>