<?php
session_start();
require_once '../../includes/auth.php';
require_login();

// Récupérer les étudiants supprimés
$etudiants = $pdo->query('
    SELECT * FROM etudiants
    WHERE deleted_at IS NOT NULL
    ORDER BY deleted_at DESC
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille — ENSAH</title>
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
        .stats { font-size: 13px; color: #999; margin-bottom: 0.8rem; }
        .table-wrap { background: #fff; border-radius: 16px; overflow: hidden; border: 1px solid #eee; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #e53935; }
        thead th { color: #fff; padding: 12px 16px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #fff5f5; }
        tbody td { padding: 12px 16px; font-size: 13px; color: #333; }
        .btn-restore { background: #e8f5e9; color: #1D9E75; border: none; padding: 5px 12px; border-radius: 10px; font-size: 12px; cursor: pointer; text-decoration: none; }
        .btn-restore:hover { background: #c8e6c9; }
        .empty { text-align: center; padding: 3rem; color: #999; font-size: 14px; }
        .badge-deleted { background: #fff5f5; color: #dc2626; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-trash" style="margin-right:8px;"></i>
        Corbeille
    </span>
    <a href="liste.php" class="btn-back">
        <i class="ti ti-arrow-left" style="font-size:13px;"></i>
        Retour
    </a>
</nav>

<div class="container">

    <div class="page-header">
        <h1>Étudiants supprimés</h1>
    </div>

    <p class="stats"><?= count($etudiants) ?> étudiant(s) dans la corbeille</p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Massar</th>
                    <th>CIN</th>
                    <th>Email</th>
                    <th>Supprimé le</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($etudiants)): ?>
                    <tr>
                        <td colspan="8" class="empty">
                            <i class="ti ti-trash-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                            Corbeille vide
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
                            <td><?= $etudiant['deleted_at'] ?></td>
                            <td>
                                <span class="badge-deleted">Supprimé</span>
                            </td>
                            <td>
                                <a href="restaurer.php?id=<?= $etudiant['id'] ?>"
                                   class="btn-restore"
                                   onclick="return confirm('Restaurer cet étudiant ?')">
                                    <i class="ti ti-restore"></i>
                                    Restaurer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>