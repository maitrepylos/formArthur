<?php
require_once 'db_config.php';
require_once 'simple_auth.php';

try {
    $pdo = getDatabaseConnection();

    // Créer la table
    $sql = file_get_contents('setup_simple_auth.sql');
    $pdo->exec($sql);

    echo "Table d'authentification créée avec succès!<br>";

    // Créer un utilisateur admin
    $auth = new SimpleAuth($pdo);

    if ($auth->createUser('admin', 'admin@artiming.com', 'admin123')) {
        echo "Utilisateur admin créé avec succès!<br>";
        echo "<strong>Email:</strong> admin@artiming.com<br>";
        echo "<strong>Mot de passe:</strong> admin123<br>";
        echo "<br><a href='login.php'>Se connecter</a>";
    } else {
        echo "L'utilisateur admin existe déjà ou erreur lors de la création.<br>";
        echo "<a href='login.php'>Se connecter</a>";
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage();
}