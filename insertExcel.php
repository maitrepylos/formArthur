<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import/Export Participants Excel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            color: white;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(44, 62, 80, 0.9);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #ecf0f1;
            font-size: 2.2em;
            margin-bottom: 10px;
        }

        .header p {
            color: #bdc3c7;
            font-size: 1.1em;
        }

        .form-section {
            background: rgba(52, 73, 94, 0.8);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #3498db;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #ecf0f1;
            font-size: 16px;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input {
            display: none;
        }

        .file-input-button {
            display: inline-block;
            padding: 12px 25px;
            background: #3498db;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
            text-align: center;
            width: 100%;
            border: 2px dashed #3498db;
        }

        .file-input-button:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        .file-selected {
            margin-top: 10px;
            padding: 10px;
            background: rgba(46, 204, 113, 0.2);
            border: 1px solid #27ae60;
            border-radius: 6px;
            color: #27ae60;
            font-weight: bold;
        }

        .info-box {
            background: rgba(52, 152, 219, 0.2);
            border: 1px solid #3498db;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-box h3 {
            color: #3498db;
            margin-bottom: 10px;
        }

        .info-box ul {
            list-style-type: none;
            padding-left: 0;
        }

        .info-box li {
            margin-bottom: 5px;
            padding-left: 20px;
            position: relative;
        }

        .info-box li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #27ae60;
            font-weight: bold;
        }

        .buttons {
            text-align: center;
            margin-top: 25px;
        }

        .button-row {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 150px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: #2ecc71;
            color: white;
        }

        .btn-primary:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .btn-info {
            background: #3498db;
            color: white;
        }

        .btn-info:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        .btn-disabled {
            background: #7f8c8d !important;
            cursor: not-allowed !important;
            opacity: 0.6;
        }

        .btn-disabled:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success {
            background: #27ae60;
            color: white;
        }

        .error {
            background: #e74c3c;
            color: white;
        }

        .warning {
            background: #f39c12;
            color: white;
        }

        .stats-box {
            background: rgba(46, 204, 113, 0.2);
            border: 1px solid #27ae60;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }

        .stats-box h3 {
            color: #27ae60;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .header h1 {
                font-size: 1.8em;
            }

            .btn {
                width: 100%;
                margin: 5px 0;
            }

            .button-row {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Import/Export Participants Excel</h1>
        <p>Gérez vos données de participants avec Excel</p>
    </div>

    <?php
    require_once 'vendor/autoload.php';

    // Configuration de la base de données
    $dbPath = './db.sqlite';

    // Fonction pour compter les participants
    function countParticipants($dbPath) {
        try {
            $pdo = new PDO('sqlite:' . $dbPath);
            $stmt = $pdo->query("SELECT COUNT(*) FROM participants");
            return $stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }

    // Vérifier s'il y a des messages d'erreur de l'export
    if (isset($_GET['error'])) {
        if ($_GET['error'] === 'no_data') {
            echo '<div class="message warning">⚠ Aucun participant à exporter!</div>';
        } else {
            echo '<div class="message error">✗ Erreur lors de l\'export: ' . htmlspecialchars($_GET['error']) . '</div>';
        }
    }

    // Traitement du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'truncate') {
                // Vider la base de données
                try {
                    $pdo = new PDO('sqlite:' . $dbPath);
                    $pdo->exec("DELETE FROM participants");
                    $pdo->exec("DELETE FROM sqlite_sequence WHERE name='participants'");
                    echo '<div class="message success">✓ Base de données vidée avec succès!</div>';
                } catch (Exception $e) {
                    echo '<div class="message error">✗ Erreur lors de la suppression: ' . $e->getMessage() . '</div>';
                }
            } elseif ($_POST['action'] === 'import' && isset($_FILES['excel_file'])) {
                // Import du fichier Excel
                $uploadedFile = $_FILES['excel_file'];

                if ($uploadedFile['error'] === UPLOAD_ERR_OK) {
                    try {
                        // Charger le fichier avec PhpSpreadsheet
                        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
                        $spreadsheet = $reader->load($uploadedFile['tmp_name']);
                        $worksheet = $spreadsheet->getActiveSheet();

                        // Connexion à la base de données
                        $pdo = new PDO('sqlite:' . $dbPath);
                        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        // Préparer la requête d'insertion
                        $insertSQL = "INSERT INTO participants (nom, prenom, sexe, epreuve, date_naissance, nationalite, club,acquite) VALUES (?, ?, ?, ?, ?, ?, ?,?)";
                        $stmt = $pdo->prepare($insertSQL);

                        $rowCount = 0;
                        $errorCount = 0;
                        $errors = [];

                        // Lire les données (en commençant à la ligne 2 pour ignorer les en-têtes)
                        foreach ($worksheet->getRowIterator(2) as $row) {
                            $cellIterator = $row->getCellIterator();
                            $cellIterator->setIterateOnlyExistingCells(false);

                            $data = [];
                            foreach ($cellIterator as $cell) {
                                $data[] = $cell->getCalculatedValue();
                            }

                            // Vérifier si la ligne n'est pas vide
                            if (!empty(array_filter($data))) {
                                try {
                                    // Mapper les colonnes selon l'ordre: Nom, Prénom, Sexe, Epreuve, Date de naissance, Nationalité, Club
                                    $nom = trim($data[1] ?? 'Doe');
                                    $prenom = trim($data[2] ?? 'John');
                                    $sexe = strtoupper(trim($data[3] ?? 'X'));
                                    $epreuve = trim($data[4] ?? '6km');
                                    $date_recup = trim($data[5] ?? '01-01-1900');
                                    $dateNaissance = DateTime::createFromFormat('d-m-Y', $date_recup);
                                    $nationalite = trim($data[6] ?? 'BE');
                                    $club = trim($data[7] ?? 'TOTO');
                                    $acquite = (int)($data[8] ?? 0);


                                    // Valider le sexe
                                    if (!in_array($sexe, ['M', 'F', 'X'])) {
                                        throw new Exception("Sexe invalide dans la ligne " . ($rowCount + 2) . " (doit être M, F ou X)");
                                    }

                                    // Traiter la date de naissance
                                    if (is_numeric($data[5])) {
                                        // Date Excel (nombre de jours depuis 1900-01-01)
                                        $dateNaissance = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data[5])->format('Y-m-d');
                                    } else {
                                        // Essayer de parser la date en texte
                                        if (!$dateNaissance) {
                                            $dateNaissance = DateTime::createFromFormat('Y-m-d', '1900-01-01');
                                        }
                                        if (!$dateNaissance) {
                                            throw new Exception("Format de date invalide dans la ligne " . ($rowCount + 2));
                                        }
                                        $dateNaissance = $dateNaissance->format('Y-m-d');
                                    }

                                    // Insérer les données
                                    try {
                                        $stmt->execute([$nom, $prenom, $sexe, $epreuve, $dateNaissance, $nationalite, $club,$acquite]);
                                    } catch (Exception $e) {
                                        throw new Exception("Erreur lors de l'insertion à la ligne " . ($rowCount + 2) . ": " . $e->getMessage());
                                    }
                                    $rowCount++;

                                } catch (Exception $e) {
                                    $errorCount++;
                                    $errors[] = $e->getMessage();
                                    if (count($errors) > 10) { // Limiter le nombre d'erreurs affichées
                                        $errors[] = "... et " . ($errorCount - 10) . " autres erreurs";
                                        break;
                                    }
                                }
                            }
                        }

                        // Afficher les résultats
                        if ($rowCount > 0) {
                            echo '<div class="message success">✓ Import terminé avec succès!<br>';
                            echo 'Participants importés: ' . $rowCount . '</div>';
                        }

                        if ($errorCount > 0) {
                            echo '<div class="message warning">⚠ Erreurs rencontrées: ' . $errorCount . '<br>';
                            echo implode('<br>', $errors) . '</div>';
                        }

                    } catch (Exception $e) {
                        echo '<div class="message error">✗ Erreur lors de l\'import: ' . $e->getMessage() . '</div>';
                    }
                } else {
                    echo '<div class="message error">✗ Erreur lors du téléchargement du fichier.</div>';
                }
            }
        }
    }

    // Afficher les statistiques
    $participantCount = countParticipants($dbPath);
    ?>

    <!-- Statistiques -->
    <div class="stats-box">
        <h3>📊 Statistiques</h3>
        <p><strong><?php echo $participantCount; ?></strong> participants dans la base de données</p>
    </div>

    <div class="info-box">
        <h3>Format Excel requis:</h3>
        <ul>
            <li>Colonne A: Id</li>
            <li>Colonne B: Nom</li>
            <li>Colonne C: Prénom</li>
            <li>Colonne D: Sexe (M/F/X)</li>
            <li>Colonne E: Epreuve</li>
            <li>Colonne F: Date de naissance (JJ-MM-AAAA)</li>
            <li>Colonne G: Nationalité</li>
            <li>Colonne H: Club / Team / Association</li>
            <li>Colonne I: Acquite</li>
        </ul>
    </div>

    <!-- Boutons d'actions -->
    <div class="button-row">
        <!-- Bouton d'export qui pointe vers le fichier séparé -->
        <?php if ($participantCount > 0): ?>
            <a href="exportExcel.php" class="btn btn-info">
                📥 Exporter Excel
            </a>
        <?php else: ?>
            <span class="btn btn-info btn-disabled" title="Aucun participant à exporter">
                📥 Exporter Excel
            </span>
        <?php endif; ?>

        <form method="post" style="display: inline;">
            <button type="submit" name="action" value="truncate" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir vider la base de données ?')">
                🗑️ Vider la DB
            </button>
        </form>
    </div>

    <!-- Formulaire pour l'import -->
    <form method="post" enctype="multipart/form-data" id="importForm">
        <div class="form-section">
            <div class="form-group">
                <label for="excel_file">Sélectionner le fichier Excel (.xlsx)</label>
                <div class="file-input-wrapper">
                    <input type="file" id="excel_file" name="excel_file" class="file-input" accept=".xlsx,.xls" required>
                    <label for="excel_file" class="file-input-button">
                        📁 Choisir un fichier Excel
                    </label>
                </div>
                <div id="file-selected" class="file-selected" style="display: none;"></div>
            </div>
        </div>

        <div class="buttons">
            <button type="submit" name="action" value="import" class="btn btn-primary">
                📤 Importer Excel
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('excel_file').addEventListener('change', function(e) {
        const fileSelected = document.getElementById('file-selected');
        const fileName = e.target.files[0]?.name;

        if (fileName) {
            fileSelected.textContent = '✓ Fichier sélectionné: ' + fileName;
            fileSelected.style.display = 'block';
        } else {
            fileSelected.style.display = 'none';
        }
    });
</script>
</body>
</html>
