<?php
session_start();
require_once '../../includes/auth.php';
require_login();

if ($_SESSION['role'] !== 'enseignant' && $_SESSION['role'] !== 'admin') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$erreur    = null;
$etudiant  = null;
$absences  = [];
$search    = '';

if (isset($_POST['massar'])) {
    $search = trim($_POST['massar']);

    // Chercher l'étudiant par Massar ou CIN
    $stmt = $pdo->prepare('
        SELECT * FROM etudiants
        WHERE (massar = ? OR cin = ?)
        AND deleted_at IS NULL
    ');
    $stmt->execute([$search, $search]);
    $etudiant = $stmt->fetch();

    if (!$etudiant) {
        $erreur = 'Aucun étudiant trouvé avec l\'identifiant : ' . htmlspecialchars($search);
    } else {
        // Récupérer les absences de l'année en cours
        $absences_stmt = $pdo->prepare('
            SELECT a.*, el.titre AS element_titre, el.code AS element_code
            FROM absences a
            JOIN elements el ON a.element_id = el.id
            WHERE a.etudiant_id = ?
            AND YEAR(a.date_absence) = YEAR(NOW())
            ORDER BY a.date_absence DESC
        ');
        $absences_stmt->execute([$etudiant['id']]);
        $absences = $absences_stmt->fetchAll();
    }
}

// Stats absences
$total         = count($absences);
$justifiees    = count(array_filter($absences, fn($a) => $a['etat'] === 'justifiee'));
$non_justifiees = count(array_filter($absences, fn($a) => $a['etat'] === 'non_justifiee'));
$annulees      = count(array_filter($absences, fn($a) => $a['etat'] === 'annulee'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche étudiant — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }
        .navbar { background: #5b6fd6; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 15px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }
        .container { max-width: 900px; margin: 1.5rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 16px; padding: 1.25rem; border: 1px solid #eee; margin-bottom: 1rem; }
        .card-title { font-size: 15px; font-weight: 700; color: #0d1b3e; margin-bottom: 1rem; padding-bottom: 0.8rem; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 8px; }
        .search-row { display: flex; gap: 10px; align-items: flex-end; }
        .field { flex: 1; }
        .field label { font-size: 11px; color: #555; font-weight: 500; display: block; margin-bottom: 4px; text-transform: uppercase; }
        .field input { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 10px 14px; font-size: 14px; outline: none; }
        .field input:focus { border-color: #5b6fd6; }
        .btn-search { background: #5b6fd6; color: #fff; border: none; padding: 10px 20px; border-radius: 10px; font-size: 14px; cursor: pointer; white-space: nowrap; }
        .btn-search:hover { background: #4a5ec4; }
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; display: flex; align-items: center; gap: 8px; }
        .etudiant-profile { display: flex; align-items: center; gap: 16px; margin-bottom: 1rem; }
        .profile-photo { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #5b6fd6; }
        .profile-avatar { width: 80px; height: 80px; border-radius: 50%; background: #eef1fd; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700; color: #5b6fd6; border: 3px solid #5b6fd6; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 1rem; }
        @media(max-width:600px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        .stat-card { background: #fff; border-radius: 12px; padding: 1rem; text-align: center; border: 1px solid #eee; }
        .stat-num { font-size: 24px; font-weight: 700; margin: 0; }
        .stat-label { font-size: 12px; color: #999; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 10px 14px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 10px 14px; font-size: 13px; color: #333; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-non_justifiee { background: #fff5f5; color: #dc2626; }
        .badge-justifiee { background: #e8f5e9; color: #1D9E75; }
        .badge-annulee { background: #f5f5f5; color: #999; }
        .empty { text-align: center; padding: 2rem; color: #999; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-user-search" style="margin-right:6px;"></i>
        Fiche d'absence étudiant
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</nav>

<div class="container">

    <!-- Recherche -->
    <div class="card">
        <p class="card-title">
            <i class="ti ti-search" style="color:#5b6fd6;"></i>
            Chercher un étudiant
        </p>
        <form method="POST">
            <div class="search-row">
                <div class="field">
                    <label>Identifiant Massar ou CIN</label>
                    <input type="text" name="massar"
                        placeholder="ex: M138396464 ou AB123456"
                        value="<?= htmlspecialchars($search) ?>"
                        autofocus required>
                </div>
                <button type="submit" class="btn-search">
                    <i class="ti ti-search"></i> Chercher
                </button>
            </div>
        </form>
    </div>

    <?php if ($erreur): ?>
        <div class="erreur">
            <i class="ti ti-alert-circle" style="font-size:16px;"></i>
            <?= $erreur ?>
        </div>
    <?php endif; ?>

    <?php if ($etudiant): ?>

        <!-- Profil étudiant -->
        <div class="card">
            <div class="etudiant-profile">
                <?php if (!empty($etudiant['photo']) && file_exists('../../' . $etudiant['photo'])): ?>
                    <img src="../../<?= htmlspecialchars($etudiant['photo']) ?>"
                         alt="photo" class="profile-photo">
                <?php else: ?>
                    <div class="profile-avatar">
                        <?= strtoupper(substr($etudiant['nom_fr'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <div>
                    <p style="font-size:20px; font-weight:700; color:#0d1b3e; margin:0;">
                        <?= htmlspecialchars($etudiant['nom_fr'] . ' ' . $etudiant['prenom_fr']) ?>
                    </p>
                    <p style="font-size:13px; color:#999; margin:4px 0 0;">
                        Massar : <?= htmlspecialchars($etudiant['massar']) ?>
                    </p>
                    <p style="font-size:13px; color:#999; margin:2px 0 0;">
                        Email : <?= htmlspecialchars($etudiant['email']) ?>
                    </p>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="stats-grid">
                <div class="stat-card">
                    <p class="stat-num" style="color:#5b6fd6;"><?= $total ?></p>
                    <p class="stat-label">Total absences</p>
                </div>
                <div class="stat-card">
                    <p class="stat-num" style="color:#dc2626;"><?= $non_justifiees ?></p>
                    <p class="stat-label">Non justifiées</p>
                </div>
                <div class="stat-card">
                    <p class="stat-num" style="color:#1D9E75;"><?= $justifiees ?></p>
                    <p class="stat-label">Justifiées</p>
                </div>
                <div class="stat-card">
                    <p class="stat-num" style="color:#999;"><?= $annulees ?></p>
                    <p class="stat-label">Annulées</p>
                </div>
            </div>
        </div>

        <!-- Liste absences -->
        <div class="card">
            <p class="card-title">
                <i class="ti ti-calendar-off" style="color:#5b6fd6;"></i>
                Fiche d'absences — Année <?= date('Y') ?>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Élément</th>
                        <th>Type</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($absences)): ?>
                        <tr>
                            <td colspan="4" class="empty">
                                <i class="ti ti-calendar-check" style="font-size:30px; display:block; margin-bottom:8px; color:#1D9E75;"></i>
                                Aucune absence cette année ✅
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($absences as $a): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($a['date_absence'])) ?></td>
                                <td>
                                    <p style="margin:0;"><?= htmlspecialchars($a['element_titre']) ?></p>
                                    <p style="font-size:11px; color:#999; margin:0;"><?= htmlspecialchars($a['element_code']) ?></p>
                                </td>
                                <td><?= htmlspecialchars($a['type_seance']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $a['etat'] ?>">
                                        <?= htmlspecialchars($a['etat']) ?>
                                    </span>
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