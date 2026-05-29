<?php
session_start();
require_once '../../includes/auth.php';
require_login();

// Récupérer tous les étudiants actifs
$etudiants = $pdo->query('
    SELECT e.nom_fr, e.prenom_fr, e.massar, e.cin, 
           e.email, e.telephone, e.date_naissance,
           c.intitule AS classe
    FROM etudiants e
    LEFT JOIN inscriptions i ON e.id = i.etudiant_id
    LEFT JOIN classes c ON i.classe_id = c.id
    WHERE e.deleted_at IS NULL
    ORDER BY e.nom_fr
')->fetchAll();

// Entête CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=etudiants_' . date('d-m-Y') . '.csv');

// Ouvrir le fichier CSV
$output = fopen('php://output', 'w');

// BOM pour Excel (support UTF-8)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Entête des colonnes
fputcsv($output, [
    'Nom', 'Prénom', 'Massar', 'CIN',
    'Email', 'Téléphone', 'Date naissance', 'Classe'
], ';');

// Données
foreach ($etudiants as $e) {
    fputcsv($output, [
        $e['nom_fr'],
        $e['prenom_fr'],
        $e['massar'],
        $e['cin'],
        $e['email'],
        $e['telephone'],
        $e['date_naissance'],
        $e['classe']
    ], ';');
}

fclose($output);
exit;
?>