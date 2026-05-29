<?php
session_start();
require_once '../../includes/auth.php';
require_login();

// Accepter admin et enseignant
if ($_SESSION['role'] !== 'enseignant' && $_SESSION['role'] !== 'admin') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$erreur = null;
$succes = null;

$enseignant_id = $_SESSION['enseignant_id'];

// Récupérer toutes les classes
$classes = $pdo->query('
    SELECT c.*, f.alias AS filiere_alias
    FROM classes c
    JOIN niveau n ON c.niveau_id = n.id
    JOIN filiere f ON n.filiere_id = f.id
    ORDER BY f.alias
')->fetchAll();

// Récupérer tous les éléments
$elements = $pdo->query('
    SELECT e.*, m.titre AS module_titre
    FROM elements e
    JOIN modules m ON e.module_id = m.id
    ORDER BY e.code
')->fetchAll();

$etudiants = [];
$classe_id  = isset($_GET['classe_id'])  ? $_GET['classe_id']  : '';
$element_id = isset($_GET['element_id']) ? $_GET['element_id'] : '';
$type_seance = isset($_GET['type_seance']) ? $_GET['type_seance'] : 'Cours';
$date_absence = isset($_GET['date_absence']) ? $_GET['date_absence'] : date('Y-m-d');

if ($classe_id) {
    $stmt = $pdo->prepare('
        SELECT e.* FROM etudiants e
        JOIN inscriptions i ON e.id = i.etudiant_id
        WHERE i.classe_id = ? AND e.deleted_at IS NULL
        ORDER BY e.nom_fr
    ');
    $stmt->execute([$classe_id]);
    $etudiants = $stmt->fetchAll();
}

// Saisir les absences
if (isset($_POST['absences'])) {
    $date_abs   = trim($_POST['date_absence']);
    $type       = trim($_POST['type_seance']);
    $el_id      = trim($_POST['element_id']);
    $absents    = $_POST['absences'];
    $ens_id     = $enseignant_id ?? 1;

    try {
        foreach ($absents as $etudiant_id) {
            $check = $pdo->prepare('
                SELECT id FROM absences
                WHERE etudiant_id = ? AND element_id = ?
                AND date_absence = ? AND type_seance = ?
            ');
            $check->execute([$etudiant_id, $el_id, $date_abs, $type]);

            if (!$check->fetch()) {
                $pdo->prepare('
                    INSERT INTO absences
                    (etudiant_id, element_id, enseignant_id, date_absence, type_seance)
                    VALUES (?, ?, ?, ?, ?)
                ')->execute([$etudiant_id, $el_id, $ens_id, $date_abs, $type]);
            }
        }
        $succes = count($absents) . ' absence(s) enregistrée(s) !';
    } catch (PDOException $e) {
        $erreur = 'Erreur : ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie absences — ENSAH</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f8; min-height: 100vh; }

        /* NAVBAR */
        .navbar { background: #5b6fd6; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { color: #fff; font-size: 15px; font-weight: 700; }
        .btn-back { background: rgba(255,255,255,0.15); color: #fff; border: none; padding: 6px 14px; border-radius: 20px; font-size: 12px; text-decoration: none; }

        /* CONTAINER */
        .container { max-width: 900px; margin: 1.5rem auto; padding: 0 1rem; }

        /* CARD */
        .card { background: #fff; border-radius: 16px; padding: 1.25rem; border: 1px solid #eee; margin-bottom: 1rem; }
        .card-title { font-size: 15px; font-weight: 700; color: #0d1b3e; margin-bottom: 1rem; padding-bottom: 0.8rem; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 8px; }

        /* FORM GRID */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 10px; }
        @media (max-width: 600px) {
            .grid-4 { grid-template-columns: 1fr 1fr; }
            .grid-2 { grid-template-columns: 1fr; }
        }

        /* FIELD */
        .field label { font-size: 11px; color: #555; font-weight: 500; display: block; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .field select, .field input { width: 100%; border: 1.5px solid #e8e8e8; border-radius: 10px; padding: 9px 12px; font-size: 14px; outline: none; }
        .field select:focus, .field input:focus { border-color: #5b6fd6; }

        /* BUTTONS */
        .btn-primary { background: #5b6fd6; color: #fff; border: none; padding: 10px 20px; border-radius: 20px; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary:hover { background: #4a5ec4; }
        .btn-valider { background: #1D9E75; color: #fff; border: none; padding: 14px; border-radius: 16px; font-size: 15px; cursor: pointer; width: 100%; margin-top: 1rem; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-valider:hover { background: #178a65; }

        /* MESSAGES */
        .succes { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #1D9E75; display: flex; align-items: center; gap: 8px; }
        .erreur { background: #fff5f5; border: 1px solid #fca5a5; border-radius: 10px; padding: 10px 16px; margin-bottom: 1rem; font-size: 13px; color: #dc2626; display: flex; align-items: center; gap: 8px; }

        /* ETUDIANTS GRID */
        .etudiants-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; }
        @media (max-width: 480px) { .etudiants-grid { grid-template-columns: repeat(2, 1fr); } }

        /* ETUDIANT CARD */
        .etudiant-card { border: 2px solid #eee; border-radius: 16px; padding: 1rem; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; background: #fff; }
        .etudiant-card:hover { border-color: #5b6fd6; background: #f8f9ff; }
        .etudiant-card.absent { border-color: #dc2626; background: #fff5f5; }
        .etudiant-card.absent .check-icon { display: flex; }

        /* PHOTO */
        .etudiant-photo { width: 70px; height: 70px; border-radius: 50%; object-fit: cover; margin: 0 auto 8px; display: block; border: 2px solid #eee; }
        .etudiant-avatar { width: 70px; height: 70px; border-radius: 50%; background: #eef1fd; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; font-size: 22px; font-weight: 700; color: #5b6fd6; }

        /* CHECK ICON */
        .check-icon { position: absolute; top: 8px; right: 8px; width: 22px; height: 22px; background: #dc2626; border-radius: 50%; display: none; align-items: center; justify-content: center; }
        .check-icon i { font-size: 13px; color: #fff; }

        /* CHECKBOX CACHÉ */
        .etudiant-checkbox { display: none; }

        /* INFOS ETUDIANT */
        .etudiant-nom { font-size: 12px; font-weight: 600; color: #0d1b3e; margin: 0; }
        .etudiant-massar { font-size: 11px; color: #999; margin: 2px 0 0; }

        /* SELECT ALL */
        .select-all-bar { display: flex; align-items: center; justify-content: space-between; background: #f8f9ff; border-radius: 10px; padding: 10px 16px; margin-bottom: 12px; }
        .select-all-label { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #555; cursor: pointer; }
        .badge-count { background: #5b6fd6; color: #fff; padding: 2px 10px; border-radius: 20px; font-size: 12px; }

        /* EMPTY */
        .empty { text-align: center; padding: 2rem; color: #999; font-size: 14px; }

        /* FILTER BTN */
        .btn-filter { background: #5b6fd6; color: #fff; border: none; padding: 10px; border-radius: 10px; font-size: 14px; cursor: pointer; margin-top: 18px; width: 100%; }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="navbar-brand">
        <i class="ti ti-calendar-off" style="margin-right:6px;"></i>
        Saisie des absences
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

    <!-- Paramètres séance -->
    <div class="card">
        <p class="card-title">
            <i class="ti ti-settings" style="color:#5b6fd6;"></i>
            Paramètres de la séance
        </p>
        <form method="GET">
            <div class="grid-4">
                <div class="field">
                    <label>Classe *</label>
                    <select name="classe_id" required>
                        <option value="">-- Classe --</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $classe_id == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['intitule']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Élément *</label>
                    <select name="element_id" required>
                        <option value="">-- Matière --</option>
                        <?php foreach ($elements as $el): ?>
                            <option value="<?= $el['id'] ?>" <?= $element_id == $el['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($el['code'] . ' — ' . $el['titre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Type séance *</label>
                    <select name="type_seance">
                        <option value="Cours" <?= $type_seance == 'Cours' ? 'selected' : '' ?>>Cours</option>
                        <option value="TD" <?= $type_seance == 'TD' ? 'selected' : '' ?>>TD</option>
                        <option value="TP" <?= $type_seance == 'TP' ? 'selected' : '' ?>>TP</option>
                        <option value="Visite" <?= $type_seance == 'Visite' ? 'selected' : '' ?>>Visite</option>
                    </select>
                </div>
                <div class="field">
                    <label>Date *</label>
                    <input type="date" name="date_absence" value="<?= $date_absence ?>">
                </div>
            </div>
            <button type="submit" class="btn-filter">
                <i class="ti ti-users"></i>
                Charger les étudiants
            </button>
        </form>
    </div>

    <!-- Liste étudiants avec photos -->
    <?php if (!empty($etudiants)): ?>
        <div class="card">
            <p class="card-title">
                <i class="ti ti-users" style="color:#5b6fd6;"></i>
                Liste des étudiants
                <span style="font-size:13px; color:#999; font-weight:400;">
                    <?= count($etudiants) ?> étudiant(s)
                </span>
            </p>

            <form method="POST" id="form-absences">
                <input type="hidden" name="element_id"   value="<?= $element_id ?>">
                <input type="hidden" name="date_absence" value="<?= $date_absence ?>">
                <input type="hidden" name="type_seance"  value="<?= $type_seance ?>">

                <div class="select-all-bar">
                    <label class="select-all-label">
                        <input type="checkbox" id="select-all" style="width:18px;height:18px;accent-color:#dc2626;">
                        Marquer tous absents
                    </label>
                    <span class="badge-count" id="count-absent">0 absent(s)</span>
                </div>

                <div class="etudiants-grid">
                    <?php foreach ($etudiants as $e): ?>
                        <label class="etudiant-card" for="cb-<?= $e['id'] ?>">
                            <div class="check-icon">
                                <i class="ti ti-x"></i>
                            </div>

                            <?php if (!empty($e['photo']) && file_exists('../../' . $e['photo'])): ?>
                                <img src="../../<?= htmlspecialchars($e['photo']) ?>"
                                     alt="photo" class="etudiant-photo">
                            <?php else: ?>
                                <div class="etudiant-avatar">
                                    <?= strtoupper(substr($e['nom_fr'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>

                            <p class="etudiant-nom">
                                <?= htmlspecialchars($e['nom_fr']) ?><br>
                                <?= htmlspecialchars($e['prenom_fr']) ?>
                            </p>
                            <p class="etudiant-massar"><?= htmlspecialchars($e['massar']) ?></p>

                            <input type="checkbox"
                                   class="etudiant-checkbox absent-cb"
                                   name="absences[]"
                                   value="<?= $e['id'] ?>"
                                   id="cb-<?= $e['id'] ?>">
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn-valider">
                    <i class="ti ti-check" style="font-size:18px;"></i>
                    Valider les absences
                </button>
            </form>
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

<script>
// Clic sur carte étudiant → toggle absent
document.querySelectorAll('.etudiant-card').forEach(card => {
    card.addEventListener('click', function() {
        const cb = this.querySelector('.absent-cb');
        cb.checked = !cb.checked;
        this.classList.toggle('absent', cb.checked);
        updateCount();
    });
});

// Sélectionner tous
document.getElementById('select-all').addEventListener('change', function() {
    document.querySelectorAll('.absent-cb').forEach(cb => {
        cb.checked = this.checked;
        cb.closest('.etudiant-card').classList.toggle('absent', this.checked);
    });
    updateCount();
});

// Compter les absents
function updateCount() {
    const count = document.querySelectorAll('.absent-cb:checked').length;
    document.getElementById('count-absent').textContent = count + ' absent(s)';
}
</script>

</body>
</html>