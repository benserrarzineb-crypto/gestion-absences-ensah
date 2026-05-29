<?php
session_start();
require_once '../../includes/auth.php';
require_login();

// Récupérer l'ID depuis l'URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: liste.php');
    exit;
}

// Vérifier que l'étudiant existe
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id = ? AND deleted_at IS NULL');
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: liste.php');
    exit;
}

// Soft delete
$pdo->prepare('
    UPDATE etudiants
    SET deleted_at = NOW(),
        deleted_by = ?
    WHERE id = ?
')->execute([
    $_SESSION['utilisateur_id'],
    $id
]);

// Traçabilité
$pdo->prepare('
    INSERT INTO tracabilite (utilisateur_id, action, table_modifiee, ancienne_valeur)
    VALUES (?, ?, ?, ?)
')->execute([
    $_SESSION['utilisateur_id'],
    'SUPPRESSION_ETUDIANT',
    'etudiants',
    $etudiant['nom_fr'] . ' ' . $etudiant['prenom_fr']
]);

// Retour vers la liste
header('Location: liste.php?message=supprime');
exit;
?>