<?php
session_start();
require_once '../../includes/auth.php';
require_login();

// Récupérer toutes les classes pour le filtre
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();

// Filtre classe
$classe_id = isset($_GET['classe_id']) ? $_GET['classe_id'] : '';

// Recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Requête principale
if ($classe_id) {
    $stmt = $pdo->prepare('
        SELECT e.* FROM etudiants e
        JOIN inscriptions i ON e.id = i.etudiant_id
        WHERE i.classe_id = ?
        AND e.deleted_at IS NULL
        AND (e.nom_fr LIKE ? OR e.massar LIKE ? OR e.cin LIKE ?)
    ');
    $stmt->execute([$classe_id, "%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->prepare('
        SELECT * FROM etudiants
        WHERE deleted_at IS NULL
        AND (nom_fr LIKE ? OR massar LIKE ? OR cin LIKE ?)
    ');
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
}

$etudiants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des étudiants — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f8;
            min-height: 100vh;
        }
        .navbar {
            background: #5b6fd6;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand { color: #fff; font-size: 16px; font-weight: 700; }
        .navbar-links { display: flex; align-items: center; gap: 12px; }
        .btn-back {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-back:hover { background: rgba(255,255,255,0.25); }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .page-header h1 { font-size: 20px; color: #0d1b3e; }
        .btn-primary {
            background: #5b6fd6;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary:hover { background: #4a5ec4; }
        .btn-success {
            background: #1D9E75;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-success:hover { background: #178a65; }
        .filters {
            background: #fff;
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        .filters select, .filters input {
            border: 1.5px solid #e8e8e8;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 13px;
            outline: none;
            color: #111;
        }
        .filters select:focus, .filters input:focus { border-color: #5b6fd6; }
        .btn-filter {
            background: #5b6fd6;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
        }
        .table-wrap {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eee;
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 12px 16px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 12px 16px; font-size: 13px; color: #333; }
        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }
        .badge-active { background: #e8f5e9; color: #1D9E75; }
        .btn-edit {
            background: #eef1fd;
            color: #5b6fd6;
            border: none;
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-delete {
            background: #fff5f5;
            color: #dc2626;
            border: none;
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
        }
        .empty {
            text-align: center;
            padding: 3rem;
            color: #999;
            font-size: 14px;
        }
        .stats {
            font-size: 13px;
            color: #999;
            margin-bottom: 0.8rem;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-users" style="margin-right:8px;"></i>
        Liste des étudiants
    </span>
    <div class="navbar-links">
        <a href="../../index.php" class="btn-back">
            <i class="ti ti-arrow-left" style="font-size:13px;"></i>
            Retour
        </a>
    </div>
</nav>

<div class="container">

    <div class="page-header">
        <h1>Liste des étudiants</h1>
        <div style="display:flex; gap:10px;">
            <a href="ajouter.php" class="btn-primary">
                <i class="ti ti-user-plus"></i>
                Ajouter
            </a>
            <a href="export_csv.php" class="btn-success">
                <i class="ti ti-download"></i>
                Export CSV
            </a>
            <a href="corbeille.php" style="background:#fff5f5; color:#dc2626; border:none; padding:8px 18px; border-radius:20px; font-size:13px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
        <i class="ti ti-trash"></i>
        Corbeille
    </a>
        </div>
    </div>

    <!-- FILTRES -->
    <form method="GET" action="">
        <div class="filters">
            <select name="classe_id">
                <option value="">Toutes les classes</option>
                <?php foreach ($classes as $classe): ?>
                    <option value="<?= $classe['id'] ?>"
                        <?= $classe_id == $classe['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($classe['intitule']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search"
                placeholder="Rechercher nom, Massar, CIN..."
                value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn-filter">
                <i class="ti ti-search"></i>
                Rechercher
            </button>
        </div>
    </form>
    <p class="stats">
        <?= count($etudiants) ?> étudiant(s) trouvé(s)
    </p>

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
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php if (empty($etudiants)): ?>
                    <tr>
                        <td colspan="8" class="empty">
                            <i class="ti ti-users-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                            Aucun étudiant trouvé
                        </td>
                    </tr>

                <?php else: ?>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td><?= $etudiant['id'] ?></td>
                            <td>
                                <?= htmlspecialchars($etudiant['nom_fr']) ?>
                                <?= htmlspecialchars($etudiant['prenom_fr']) ?>
                            </td>
                            <td><?= htmlspecialchars($etudiant['massar']) ?></td>
                            <td><?= htmlspecialchars($etudiant['cin']) ?></td>
                            <td><?= htmlspecialchars($etudiant['email']) ?></td>
                            <td>
                                <?php
                                $stmt2 = $pdo->prepare('
                                    SELECT c.intitule FROM classes c
                                    JOIN inscriptions i ON c.id = i.classe_id
                                    WHERE i.etudiant_id = ?
                                    ORDER BY i.id DESC LIMIT 1
                                ');
                                $stmt2->execute([$etudiant['id']]);
                                $classe = $stmt2->fetch();
                                echo $classe ? htmlspecialchars($classe['intitule']) : '—';
                                ?>
                            </td>
                            <td>
                                <span class="badge badge-active">Actif</span>
                            </td>
                            <td style="display:flex; gap:6px;">
                                <a href="modifier.php?id=<?= $etudiant['id'] ?>" class="btn-edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <a href="supprimer.php?id=<?= $etudiant['id'] ?>" class="btn-delete"
                                    onclick="return confirm('Supprimer cet étudiant ?')">
                                    <i class="ti ti-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

            </tbody>
        </table>
    </div>
    </div> <!-- fin container -->

</body>
</html>