<?php
require 'vendor/autoload.php';
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $pdo = new PDO('sqlite:db.sqlite');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $errors = [];

        // Récupération et nettoyage de tous les champs
        $participant_id = isset($_POST['participant_id']) ? (int)$_POST['participant_id'] : 0;
        $dossard = isset($_POST['dossard']) ? trim($_POST['dossard']) : '';
        $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
        $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
        $genre = isset($_POST['genre']) ? trim($_POST['genre']) : '';
        $date_naissance = isset($_POST['date_naissance']) ? trim($_POST['date_naissance']) : '';
        $categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';
        $club = isset($_POST['club']) ? trim($_POST['club']) : '';
        $nationalite = isset($_POST['nationalite']) ? trim($_POST['nationalite']) : '';
       // $code_uci = isset($_POST['code_uci']) ? trim($_POST['code_uci']) : '';
        $acquite = isset($_POST['acquite']) ? 1 : 0;

        // Validation
        if ($participant_id <= 0) {
            $errors[] = "Aucun participant sélectionné";
        }

        if (empty($dossard)) {
            $errors[] = "Le numéro de dossard est requis";
        } elseif (!is_numeric($dossard)) {
            $errors[] = "Le dossard doit être un nombre";
        }

        if (empty($nom)) {
            $errors[] = "Le nom est requis";
        }

        if (empty($prenom)) {
            $errors[] = "Le prénom est requis";
        }

        // Conversion du genre (homme/femme/mixte vers M/F/X)
        $sexeMapping = ['homme' => 'M', 'femme' => 'F', 'mixte' => 'X'];
        $sexe = isset($sexeMapping[$genre]) ? $sexeMapping[$genre] : 'X';

        // Vérifier si le dossard existe déjà pour un autre participant
        if (empty($errors)) {
            $stmt = $pdo->prepare("SELECT id FROM participants WHERE dossart = ? AND id != ?");
            $stmt->execute([$dossard, $participant_id]);
            if ($stmt->fetch()) {
                $errors[] = "Ce numéro de dossard est déjà utilisé";
            }
        }

        if (empty($errors)) {
            // Mise à jour de tous les champs
            $sql = "UPDATE participants SET 
                    dossart = ?, 
                    nom = ?, 
                    prenom = ?, 
                    sexe = ?, 
                    date_naissance = ?, 
                    epreuve = ?, 
                    club = ?, 
                    nationalite = ?, 
                   -- code_uci = ?, 
                    acquite = ? 
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([
                $dossard,
                $nom,
                $prenom,
                $sexe,
                $date_naissance ?: null,
                $categorie,
                $club,
                $nationalite,
              //  $code_uci,
                $acquite,
                $participant_id
            ])) {
                // Récupérer les infos complètes du participant
                $stmt = $pdo->prepare("SELECT * FROM participants WHERE id = ?");
                $stmt->execute([$participant_id]);
                $participant = $stmt->fetch(PDO::FETCH_ASSOC);

                $acquiteText = $participant['acquite'] ? '✓ Acquité' : '✗ Non acquité';
                $acquiteColor = $participant['acquite'] ? '#27ae60' : '#e74c3c';

                echo '<div class="success-message">
                        ✅ Participant ' . htmlspecialchars($nom . ' ' . $prenom) . ' mis à jour avec succès !<br>
                        Dossard : ' . htmlspecialchars($dossard) . '
                      </div>';

                // Script pour mettre à jour l'affichage des infos
                echo '<script>
                    document.getElementById("participant-details").innerHTML = `
                        <strong>' . htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) . '</strong><br>
                        Épreuve: ' . htmlspecialchars($participant['epreuve']) . '<br>
                        Dossard actuel: ' . htmlspecialchars($participant['dossart']) . '<br>
                        <span style="color: ' . $acquiteColor . '; font-weight: bold;">
                            ' . $acquiteText . '
                        </span>
                    `;
                    
                    // Mettre à jour le checkbox visuellement
                    const acquiteCheckbox = document.getElementById("acquite");
                    const checkboxContainer = acquiteCheckbox.closest(".checkbox-container");
                    acquiteCheckbox.checked = ' . ($participant['acquite'] ? 'true' : 'false') . ';
                    
                    if (' . ($participant['acquite'] ? 'true' : 'false') . ') {
                        checkboxContainer.classList.remove("not-paid");
                        checkboxContainer.classList.add("paid");
                    } else {
                        checkboxContainer.classList.remove("paid");
                        checkboxContainer.classList.add("not-paid");
                    }
                </script>';
            } else {
                echo '<div class="error-message">❌ Erreur lors de la mise à jour</div>';
            }
        } else {
            echo '<div class="error-message">❌ Erreurs détectées :<br>' .
                implode('<br>', array_map('htmlspecialchars', $errors)) . '</div>';
        }

    } catch (PDOException $e) {
        echo '<div class="error-message">❌ Erreur de base de données: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}