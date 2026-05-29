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

// Traiter une demande (OK ou Non)
if (isset($_POST['demande_id']) && isset($_POST['reponse'])) {
    $demande_id = $_POST['demande_id'];
    $reponse    = $_POST['reponse'];
    $message    = trim($_POST['message_reponse'] ?? '');
    $etat       = $reponse === 'OK' ? 'accordee' : 'refusee';

    try {
        // Mettre à jour la demande
        $pdo->prepare('
            UPDATE demandes_permission
            SET etat = ?, reponse = ?, traite_le = NOW()
            WHERE id = ?
        ')->execute([$etat, $message, $demande_id]);

        // Récupérer l'étudiant pour la notification
        $stmt = $pdo->prepare('
            SELECT dp.etudiant_id, u.id AS utilisateur_id
            FROM demandes_permission dp
            JOIN utilisateurs u ON u.etudiant_id = dp.etudiant_id
            WHERE dp.id = ?
        ');
        $stmt->execute([$demande_id]);
        $info = $stmt->fetch();

        if ($info) {
            // Envoyer notification à l'étudiant
            $msg_notif = $etat === 'accordee'
                ? 'Votre demande de permission a été accordée ✅'
                : 'Votre demande de permission a été refusée ❌';

            $pdo->prepare('
                INSERT INTO notifications (utilisateur_id, type, message)
                VALUES (?, ?, ?)
            ')->execute([$info['utilisateur_id'], 'PERMISSION', $msg_notif]);
        }

        $succes = 'Demande traitée avec succès ! Notification envoyée à l\'étudiant.';

    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}

// Récupérer les demandes
if ($_SESSION['role'] === 'enseignant') {
    $stmt = $pdo->prepare('
        SELECT dp.*,
               e.nom_fr, e.prenom_fr, e.massar, e.photo,
               el.titre AS element_titre, el.code AS element_code
        FROM demandes_permission dp
        JOIN etudiants e ON dp.etudiant_id = e.id
        JOIN elements el ON dp.element_id = el.id
        WHERE dp.enseignant_id = ?
        ORDER BY dp.id DESC
    ');
    $stmt->execute([$enseignant_id]);
} else {
    $stmt = $pdo->query('
        SELECT dp.*,
               e.nom_fr, e.prenom_fr, e.massar, e.photo,
               el.titre AS element_titre, el.code AS element_code
        FROM demandes_permission dp
        JOIN etudiants e ON dp.etudiant_id = e.id
        JOIN elements el ON dp.element_id = el.id
        ORDER BY dp.id DESC
    ');
}
$demandes = $stmt->fetchAll();

// Séparer en attente et traitées
$en_attente = array_filter($demandes, fn($d) => $d['etat'] === 'en_attente');
$traitees   = array_filter($demandes, fn($d) => $d['etat'] !== 'en_attente');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de permission — ENSAH</title>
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
        .demande-card { border: 1px solid #eee; border-radius: 12px; padding: 1rem; margin-bottom: 10px; }
        .demande-card:hover { border-color: #5b6fd6; }
        .demande-header { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .avatar { width: 44px; height: 44px; border-radius: 50%; background: #eef1fd; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 700; color: #5b6fd6; flex-shrink: 0; overflow: hidden; }
        .avatar img { width: 44px; height: 44px; object-fit: cover; }
        .demande-message { background: #f8f9ff; border-radius: 10px; padding: 10px; font-size: 13px; color: #555; margin-bottom: 10px; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .badge-en_attente { background: #fff8e1; color: #EF9F27; }
        .badge-accordee { background: #e8f5e9; color: #1D9E75; }
        .badge-refusee { background: #fff5f5; color: #dc2626; }
        .reponse-form { display: flex; flex-direction: column; gap: 8px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee; }
        .reponse-form textarea { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 8px 12px; font-size: 13px; outline: none; resize: vertical; min-height: 60px; }
        .reponse-form textarea:focus { border-color: #5b6fd6; }
        .btn-row { display: flex; gap: 8px; }
        .btn-ok { background: #1D9E75; color: #fff; border: none; padding: 8px 20px; border-radius: 20px; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px; }
        .btn-ok:hover { background: #178a65; }
        .btn-non { background: #dc2626; color: #fff; border: none; padding: 8px 20px; border-radius: 20px; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 6px; }
        .btn-non:hover { background: #b91c1c; }
        .reponse-box { background: #f8f9ff; border-radius: 10px; padding: 8px 12px; font-size: 13px; color: #555; margin-top: 8px; }
        .empty { text-align: center; padding: 2rem; color: #999; font-size: 14px; }
        .section-title { font-size: 13px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin: 1.5rem 0 0.8rem; }
        .notif-badge { background: #dc2626; color: #fff; padding: 2px 8px; border-radius: 20px; font-size: 11px; margin-left: 6px; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-mail" style="margin-right:6px;"></i>
        Demandes de permission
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

    <!-- En attente -->
    <div class="card">
        <p class="card-title">
            <i class="ti ti-clock" style="color:#EF9F27;"></i>
            Demandes en attente
            <?php if (count($en_attente) > 0): ?>
                <span class="notif-badge"><?= count($en_attente) ?></span>
            <?php endif; ?>
        </p>

        <?php if (empty($en_attente)): ?>
            <div class="empty">
                <i class="ti ti-check" style="font-size:30px; display:block; margin-bottom:8px; color:#1D9E75;"></i>
                Aucune demande en attente
            </div>
        <?php else: ?>
            <?php foreach ($en_attente as $d): ?>
                <div class="demande-card">
                    <div class="demande-header">
                        <div class="avatar">
                            <?php if (!empty($d['photo']) && file_exists('../../' . $d['photo'])): ?>
                                <img src="../../<?= htmlspecialchars($d['photo']) ?>" alt="photo">
                            <?php else: ?>
                                <?= strtoupper(substr($d['nom_fr'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p style="font-size:14px; font-weight:600; color:#0d1b3e; margin:0;">
                                <?= htmlspecialchars($d['nom_fr'] . ' ' . $d['prenom_fr']) ?>
                            </p>
                            <p style="font-size:12px; color:#999; margin:2px 0 0;">
                                <?= htmlspecialchars($d['massar']) ?> —
                                <?= htmlspecialchars($d['element_code'] . ' ' . $d['element_titre']) ?>
                            </p>
                            <p style="font-size:11px; color:#bbb; margin:2px 0 0;">
                                <?= date('d/m/Y H:i', strtotime($d['id'])) ?>
                            </p>
                        </div>
                        <span class="badge badge-en_attente" style="margin-left:auto;">En attente</span>
                    </div>

                    <div class="demande-message">
                        <i class="ti ti-message" style="font-size:13px; margin-right:4px;"></i>
                        <?= htmlspecialchars($d['message']) ?>
                    </div>

                    <form method="POST" class="reponse-form">
                        <input type="hidden" name="demande_id" value="<?= $d['id'] ?>">
                        <textarea name="message_reponse" placeholder="Message de réponse (optionnel)..."></textarea>
                        <div class="btn-row">
                            <button type="submit" name="reponse" value="OK" class="btn-ok">
                                <i class="ti ti-check"></i> OK — Accorder
                            </button>
                            <button type="submit" name="reponse" value="Non" class="btn-non">
                                <i class="ti ti-x"></i> Non — Refuser
                            </button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Traitées -->
    <?php if (!empty($traitees)): ?>
        <p class="section-title">Demandes traitées (<?= count($traitees) ?>)</p>
        <div class="card">
            <?php foreach ($traitees as $d): ?>
                <div class="demande-card">
                    <div class="demande-header">
                        <div class="avatar">
                            <?php if (!empty($d['photo']) && file_exists('../../' . $d['photo'])): ?>
                                <img src="../../<?= htmlspecialchars($d['photo']) ?>" alt="photo">
                            <?php else: ?>
                                <?= strtoupper(substr($d['nom_fr'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p style="font-size:14px; font-weight:600; color:#0d1b3e; margin:0;">
                                <?= htmlspecialchars($d['nom_fr'] . ' ' . $d['prenom_fr']) ?>
                            </p>
                            <p style="font-size:12px; color:#999; margin:2px 0 0;">
                                <?= htmlspecialchars($d['element_code'] . ' ' . $d['element_titre']) ?>
                            </p>
                        </div>
                        <span class="badge badge-<?= $d['etat'] ?>" style="margin-left:auto;">
                            <?= $d['etat'] === 'accordee' ? 'Accordée ✅' : 'Refusée ❌' ?>
                        </span>
                    </div>
                    <?php if ($d['reponse']): ?>
                        <div class="reponse-box">
                            <i class="ti ti-message-reply" style="font-size:13px; margin-right:4px;"></i>
                            <?= htmlspecialchars($d['reponse']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>