<?php
require_once 'simple_auth.php';

$pdo = getDatabaseConnection();
$auth = new SimpleAuth($pdo);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Variables globales pour l'utilisateur connecté
$currentUser = $auth->getCurrentUser();
