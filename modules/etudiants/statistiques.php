<?php
session_start();
require_once '../../includes/auth.php';
require_login();

// Récupérer les classes
$classes = $pdo->query('
    SELECT c.*, f.alias AS filiere_alias
    FROM classes c
    JOIN niveau n ON c.niveau_id = n.id
    JOIN filiere f ON n.filiere_id = f.id
    ORDER BY f.alias
')->fetchAll();

$classe_id = isset($_GET['classe_id']) ? $_GET['classe_id'] : '';
$stats = [];
$classe_info = null;

if ($classe_id) {
    // Info classe
    $stmt = $pdo->prepare('
        SELECT c.*, f.alias AS filiere_alias
        FROM classes c
        JOIN niveau n ON c.niveau_id = n.id
        JOIN filiere f ON n.filiere_id = f.id
        WHERE c.id = ?
    ');
    $stmt->execute([$classe_id]);
    $classe_info = $stmt->fetch();

    // Stats par étudiant
    $stmt = $pdo->prepare('
        SELECT e.id, e.nom_fr, e.prenom_fr, e.massar, e.photo,
            COUNT(a.id) AS total_absences,
            SUM(a.etat = "non_justifiee") AS non_justifiees,
            SUM(a.etat = "justifiee")     AS justifiees,
            SUM(a.etat = "annulee")       AS annulees
        FROM etudiants e
        JOIN inscriptions i ON e.id = i.etudiant_id
        LEFT JOIN absences a ON a.etudiant_id = e.id
            AND YEAR(a.date_absence) = YEAR(NOW())
        WHERE i.classe_id = ?
        AND e.deleted_at IS NULL
        GROUP BY e.id
        ORDER BY total_absences DESC
    ');
    $stmt->execute([$classe_id]);
    $stats = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 15px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }
        .container { max-width: 1000px; margin: 1.5rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 16px; padding: 1.25rem; border: 1px solid #eee; margin-bottom: 1rem; }
        .card-title { font-size: 15px; font-weight: 700; color: #0d1b3e; margin-bottom: 1rem; padding-bottom: 0.8rem; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 8px; }
        .filter-row { display: flex; gap: 10px; align-items: flex-end; }
        .field { flex: 1; }
        .field label { font-size: 11px; color: #555; font-weight: 500; display: block; margin-bottom: 4px; text-transform: uppercase; }
        .field select { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 10px 14px; font-size: 14px; outline: none; }
        .field select:focus { border-color: #5b6fd6; }
        .btn-filter { background: #5b6fd6; color: #fff; border: none; padding: 10px 20px; border-radius: 10px; font-size: 14px; cursor: pointer; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 1rem; }
        @media(max-width:600px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        .stat-card { border-radius: 12px; padding: 1rem; text-align: center; }
        .stat-num { font-size: 24px; font-weight: 700; margin: 0; }
        .stat-label { font-size: 12px; color: #999; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 10px 14px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 10px 14px; font-size: 13px; color: #333; }
        .etudiant-info { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #eef1fd; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #5b6fd6; flex-shrink: 0; overflow: hidden; }
        .avatar img { width: 36px; height: 36px; object-fit: cover; }
        .progress-bar { width: 100%; background: #eee; border-radius: 20px; height: 8px; margin-top: 4px; }
        .progress-fill { height: 8px; border-radius: 20px; background: #dc2626; }
        .badge-danger { background: #fff5f5; color: #dc2626; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-warning { background: #fff8e1; color: #EF9F27; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-ok { background: #e8f5e9; color: #1D9E75; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .empty { text-align: center; padding: 2rem; color: #999; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-chart-bar" style="margin-right:6px;"></i>
        Statistiques des absences
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</nav>

<div class="container">

    <!-- Filtre classe -->
    <div class="card">
        <p class="card-title">
            <i class="ti ti-filter" style="color:#5b6fd6;"></i>
            Choisir une classe
        </p>
        <form method="GET">
            <div class="filter-row">
                <div class="field">
                    <label>Classe</label>
                    <select name="classe_id">
                        <option value="">-- Choisir --</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $classe_id == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['intitule'] . ' — ' . $c['filiere_alias']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-filter">
                    <i class="ti ti-chart-bar"></i> Afficher
                </button>
            </div>
        </form>
    </div>

    <?php if (!empty($stats) && $classe_info): ?>

        <!-- Stats globales -->
        <?php
        $total_abs   = array_sum(array_column($stats, 'total_absences'));
        $total_nj    = array_sum(array_column($stats, 'non_justifiees'));
        $total_j     = array_sum(array_column($stats, 'justifiees'));
        $total_ann   = array_sum(array_column($stats, 'annulees'));
        ?>
        <div class="stats-grid">
            <div class="stat-card" style="background:#eef1fd;">
                <p class="stat-num" style="color:#5b6fd6;"><?= count($stats) ?></p>
                <p class="stat-label">Étudiants</p>
            </div>
            <div class="stat-card" style="background:#fff5f5;">
                <p class="stat-num" style="color:#dc2626;"><?= $total_abs ?></p>
                <p class="stat-label">Total absences</p>
            </div>
            <div class="stat-card" style="background:#fff8e1;">
                <p class="stat-num" style="color:#EF9F27;"><?= $total_nj ?></p>
                <p class="stat-label">Non justifiées</p>
            </div>
            <div class="stat-card" style="background:#e8f5e9;">
                <p class="stat-num" style="color:#1D9E75;"><?= $total_j ?></p>
                <p class="stat-label">Justifiées</p>
            </div>
        </div>

        <!-- Tableau stats par étudiant -->
        <div class="card">
            <p class="card-title">
                <i class="ti ti-users" style="color:#5b6fd6;"></i>
                Classe : <?= htmlspecialchars($classe_info['intitule']) ?>
                <span style="font-size:13px; color:#999; font-weight:400;">Année <?= date('Y') ?></span>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Total</th>
                        <th>Non justifiées</th>
                        <th>Justifiées</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats as $s): ?>
                        <tr>
                            <td>
                                <div class="etudiant-info">
                                    <div class="avatar">
                                        <?php if (!empty($s['photo']) && file_exists('../../' . $s['photo'])): ?>
                                            <img src="../../<?= htmlspecialchars($s['photo']) ?>" alt="">
                                        <?php else: ?>
                                            <?= strtoupper(substr($s['nom_fr'], 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p style="margin:0; font-weight:500;">
                                            <?= htmlspecialchars($s['nom_fr'] . ' ' . $s['prenom_fr']) ?>
                                        </p>
                                        <p style="font-size:11px; color:#999; margin:0;">
                                            <?= htmlspecialchars($s['massar']) ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong><?= $s['total_absences'] ?></strong>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width:<?= min(100, $s['total_absences'] * 10) ?>%;"></div>
                                </div>
                            </td>
                            <td style="color:#dc2626; font-weight:500;"><?= $s['non_justifiees'] ?></td>
                            <td style="color:#1D9E75; font-weight:500;"><?= $s['justifiees'] ?></td>
                            <td>
                                <?php if ($s['non_justifiees'] >= SEUIL_ABSENCES): ?>
                                    <span class="badge-danger">⚠️ Avertissement</span>
                                <?php elseif ($s['non_justifiees'] >= SEUIL_ABSENCES - 1): ?>
                                    <span class="badge-warning">Attention</span>
                                <?php else: ?>
                                    <span class="badge-ok">✅ OK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($classe_id): ?>
        <div class="card">
            <div class="empty">
                <i class="ti ti-users-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                Aucun étudiant dans cette classe
            </div>
        </div>
    <?php endif; ?>

</div>

</body>
</html>