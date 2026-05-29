<?php
session_start();
require_once '../../includes/auth.php';
require_login();

if ($_SESSION['role'] !== 'enseignant' && $_SESSION['role'] !== 'admin') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$erreur = null;
$succes = null;
$enseignant_id = $_SESSION['enseignant_id'];

// Annuler une absence
if (isset($_GET['annuler_id'])) {
    $absence_id = $_GET['annuler_id'];

    // Récupérer l'absence
    $stmt = $pdo->prepare('SELECT * FROM absences WHERE id = ?');
    $stmt->execute([$absence_id]);
    $absence = $stmt->fetch();

    if ($absence) {
        // Calculer la différence en heures
        $date_absence  = new DateTime($absence['date_absence']);
        $date_actuelle = new DateTime();
        $diff_heures   = ($date_actuelle->getTimestamp() - $date_absence->getTimestamp()) / 3600;

        if ($diff_heures < SEUIL_ANNULATION) {
            // Annuler l'absence
            $pdo->prepare('UPDATE absences SET etat = "annulee" WHERE id = ?')
                ->execute([$absence_id]);

            // Traçabilité
            $pdo->prepare('
                INSERT INTO tracabilite (utilisateur_id, action, table_modifiee)
                VALUES (?, ?, ?)
            ')->execute([$_SESSION['utilisateur_id'], 'ANNULATION_ABSENCE', 'absences']);

            $succes = 'Absence annulée avec succès !';
        } else {
            $erreur = 'Impossible d\'annuler : délai de ' . SEUIL_ANNULATION . 'h dépassé !';
        }
    }
}

// Récupérer les absences de l'enseignant
if ($_SESSION['role'] === 'enseignant') {
    $stmt = $pdo->prepare('
        SELECT a.*, e.nom_fr, e.prenom_fr, e.massar, e.photo,
               el.titre AS element_titre, el.code AS element_code
        FROM absences a
        JOIN etudiants e ON a.etudiant_id = e.id
        JOIN elements el ON a.element_id = el.id
        WHERE a.enseignant_id = ?
        AND a.etat != "annulee"
        ORDER BY a.date_absence DESC
        LIMIT 50
    ');
    $stmt->execute([$enseignant_id]);
} else {
    $stmt = $pdo->query('
        SELECT a.*, e.nom_fr, e.prenom_fr, e.massar, e.photo,
               el.titre AS element_titre, el.code AS element_code
        FROM absences a
        JOIN etudiants e ON a.etudiant_id = e.id
        JOIN elements el ON a.element_id = el.id
        WHERE a.etat != "annulee"
        ORDER BY a.date_absence DESC
        LIMIT 50
    ');
}
$absences = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuler absence — ENSAH</title>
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
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; display: flex; align-items: center; gap: 8px; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; display: flex; align-items: center; gap: 8px; }
        .info { background: #eef1fd; border: 1px solid #c5cdf6; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #5b6fd6; display: flex; align-items: center; gap: 8px; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #5b6fd6; }
        thead th { color: #fff; padding: 12px 16px; font-size: 13px; text-align: left; }
        tbody tr { border-bottom: 1px solid #f0f0f0; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 12px 16px; font-size: 13px; color: #333; }
        .etudiant-info { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #eef1fd; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #5b6fd6; flex-shrink: 0; }
        .avatar img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-non-justifiee { background: #fff5f5; color: #dc2626; }
        .badge-justifiee { background: #e8f5e9; color: #1D9E75; }
        .badge-annulee { background: #f5f5f5; color: #999; }
        .btn-annuler { background: #fff5f5; color: #dc2626; border: 1px solid #fca5a5; padding: 5px 12px; border-radius: 10px; font-size: 12px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
        .btn-annuler:hover { background: #fce4e4; }
        .btn-disabled { background: #f5f5f5; color: #bbb; border: 1px solid #eee; padding: 5px 12px; border-radius: 10px; font-size: 12px; cursor: not-allowed; display: inline-flex; align-items: center; gap: 4px; }
        .diff-ok { color: #1D9E75; font-size: 12px; }
        .diff-ko { color: #dc2626; font-size: 12px; }
        .empty { text-align: center; padding: 2rem; color: #999; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-x" style="margin-right:6px;"></i>
        Annuler une absence
    </span>
    <a href="../../index.php" class="btn-back">
        <i class="ti ti-arrow-left"></i> Retour
    </a>
</nav>

<div class="container">

    <?php if ($succes): ?>
        <div class="succes"><i class="ti ti-check" style="font-size:16px;"></i> <?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="erreur"><i class="ti ti-alert-circle" style="font-size:16px;"></i> <?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <div class="info">
        <i class="ti ti-info-circle" style="font-size:16px;"></i>
        Vous pouvez annuler une absence uniquement dans les
        <strong><?= SEUIL_ANNULATION ?> heures</strong> suivant sa saisie.
    </div>

    <div class="card">
        <p class="card-title">
            <i class="ti ti-list" style="color:#5b6fd6;"></i>
            Liste des absences récentes
        </p>

        <table>
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Élément</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>État</th>
                    <th>Délai restant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($absences)): ?>
                    <tr>
                        <td colspan="7" class="empty">
                            <i class="ti ti-calendar-off" style="font-size:30px; display:block; margin-bottom:8px;"></i>
                            Aucune absence trouvée
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($absences as $a): ?>
                        <?php
                        $date_abs  = new DateTime($a['date_absence']);
                        $now       = new DateTime();
                        $diff_h    = ($now->getTimestamp() - $date_abs->getTimestamp()) / 3600;
                        $peut_annuler = $diff_h < SEUIL_ANNULATION;
                        $restant   = round(SEUIL_ANNULATION - $diff_h, 1);
                        ?>
                        <tr>
                            <td>
                                <div class="etudiant-info">
                                    <?php if (!empty($a['photo']) && file_exists('../../' . $a['photo'])): ?>
                                        <div class="avatar"><img src="../../<?= htmlspecialchars($a['photo']) ?>" alt="photo"></div>
                                    <?php else: ?>
                                        <div class="avatar"><?= strtoupper(substr($a['nom_fr'], 0, 1)) ?></div>
                                    <?php endif; ?>
                                    <div>
                                        <p style="font-size:13px; font-weight:500; margin:0;">
                                            <?= htmlspecialchars($a['nom_fr'] . ' ' . $a['prenom_fr']) ?>
                                        </p>
                                        <p style="font-size:11px; color:#999; margin:0;">
                                            <?= htmlspecialchars($a['massar']) ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p style="font-size:13px; margin:0;"><?= htmlspecialchars($a['element_titre']) ?></p>
                                <p style="font-size:11px; color:#999; margin:0;"><?= htmlspecialchars($a['element_code']) ?></p>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($a['date_absence'])) ?></td>
                            <td><?= htmlspecialchars($a['type_seance']) ?></td>
                            <td>
                                <span class="badge badge-<?= $a['etat'] ?>">
                                    <?= htmlspecialchars($a['etat']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($peut_annuler): ?>
                                    <span class="diff-ok">
                                        <i class="ti ti-clock"></i>
                                        <?= $restant ?>h restantes
                                    </span>
                                <?php else: ?>
                                    <span class="diff-ko">
                                        <i class="ti ti-clock-off"></i>
                                        Délai dépassé
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($peut_annuler): ?>
                                    <a href="?annuler_id=<?= $a['id'] ?>"
                                       class="btn-annuler"
                                       onclick="return confirm('Annuler cette absence ?')">
                                        <i class="ti ti-x"></i> Annuler
                                    </a>
                                <?php else: ?>
                                    <span class="btn-disabled">
                                        <i class="ti ti-lock"></i> Expiré
                                    </span>
                                <?php endif; ?>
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