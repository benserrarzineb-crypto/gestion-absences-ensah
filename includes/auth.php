<?php
require_once __DIR__ . '/connexion.php';
global $pdo;

// Démarre la session
function demarrer_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Vérifie si connecté
function est_connecte() {
    demarrer_session();
    return isset($_SESSION['utilisateur_id']);
}

// Vérifie le rôle
function est_admin() {
    demarrer_session();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function est_enseignant() {
    demarrer_session();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'enseignant';
}

function est_etudiant() {
    demarrer_session();
    return isset($_SESSION['role']) && $_SESSION['role'] === 'etudiant';
}

// Redirige si non connecté
function require_login() {
    if (!est_connecte()) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

// Redirige si mauvais rôle
function require_role($role) {
    require_login();
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

// Crée la session après login
function connecter_utilisateur($utilisateur) {
    demarrer_session();
    $_SESSION['utilisateur_id'] = $utilisateur['id'];
    $_SESSION['login']          = $utilisateur['login'];
    $_SESSION['role']           = $utilisateur['role'];
    $_SESSION['etudiant_id']    = $utilisateur['etudiant_id'];
    $_SESSION['enseignant_id']  = $utilisateur['enseignant_id'];
}

// Déconnecte
function deconnecter() {
    demarrer_session();
    session_destroy();
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}
?>