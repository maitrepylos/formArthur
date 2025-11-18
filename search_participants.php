<?php
header('Content-Type: text/html; charset=utf-8');

// Debug : afficher les paramètres reçus
error_log("GET params: " . print_r($_GET, true));

try {
    // Changez le nom de votre fichier de base de données ici
    $pdo = new PDO('sqlite:db.sqlite');  // ← CHANGEZ CECI
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $search = isset($_GET['search_participant']) ? trim($_GET['search_participant']) : '';

    // Debug : afficher le terme de recherche
    error_log("Search term: '$search'");

    if (empty($search)) {
        echo '<div class="no-results">Tapez au moins un caractère...</div>';
        exit;
    }

    // Test de connexion à la base
    $count = $pdo->query("SELECT COUNT(*) FROM participants")->fetchColumn();
    error_log("Total participants in DB: $count");

    // Recherche dans nom et prénom
    $stmt = $pdo->prepare("
        SELECT id, nom, prenom, sexe, epreuve, date_naissance, nationalite, club, dossart,acquite 
        FROM participants 
        WHERE nom LIKE :search OR prenom LIKE :search 
        ORDER BY nom, prenom 
        LIMIT 10
    ");

    $searchParam = '%' . $search . '%';
    $stmt->execute(['search' => $searchParam]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    error_log("Results found: " . count($results));

    if (empty($results)) {
        echo '<div class="no-results">Aucun participant trouvé pour "' . htmlspecialchars($search) . '"</div>';
        exit;
    }

    echo '<div class="autocomplete-results">';
    foreach ($results as $participant) {
        $displayText = htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']);
        $epreuve = htmlspecialchars($participant['epreuve']);

        echo '<div class="autocomplete-item" 
                   data-id="' . $participant['id'] . '"
                   data-nom="' . htmlspecialchars($participant['nom']) . '"
                   data-prenom="' . htmlspecialchars($participant['prenom']) . '"
                   data-sexe="' . $participant['sexe'] . '"
                   data-epreuve="' . htmlspecialchars($participant['epreuve']) . '"
                   data-date="' . $participant['date_naissance'] . '"
                   data-nationalite="' . htmlspecialchars($participant['nationalite']) . '"
                   data-club="' . htmlspecialchars($participant['club']) . '"
                   data-dossart="' . $participant['dossart'] . '"
                   data-acquite="' . $participant['acquite'] . '"                   
                   onclick="selectParticipant(this)">
                <strong>' . $displayText . '</strong><br>
                <small>' . $epreuve . '</small>
              </div>';
    }
    echo '</div>';

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo '<div class="error">Erreur de base de données : ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
