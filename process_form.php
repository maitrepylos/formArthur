<?php
require_once 'vendor/autoload.php';
//require_once 'auth_check.php';
require 'crud_categorie.php';
$categorie = readCategories();
use Cake\Validation\Validator;

// Fonction pour récupérer les erreurs de validation formatées
function getValidationErrors($validator, $data)
{
    $errors = $validator->validate($data);  // Utiliser validate() au lieu de errors()
    $messages = [];

    foreach ($errors as $field => $fieldErrors) {
        foreach ($fieldErrors as $rule => $message) {
            $messages[] = $message;
        }
    }

    return $messages;
}

// Traitement du formulaire
if ($_POST) {

    // Création du validateur
    $validator = new Validator();

    // Validation du nom (permettre les caractères français)
    $validator
        ->requirePresence('nom', true, 'Le nom est obligatoire')
        ->notEmptyString('nom', 'Le nom ne peut pas être vide')
        ->minLength('nom', 2, 'Le nom doit contenir au moins 2 caractères')
        ->maxLength('nom', 50, 'Le nom ne peut pas dépasser 50 caractères')
        ->add('nom', 'custom', [
            'rule' => function ($value) {
                return (bool) preg_match('/^[a-zA-ZàâäéèêëîïôöûùüÿæœÀÂÄÉÈÊËÎÏÔÖÛÙÜŸÆŒ\s\-\.]+$/u', $value);
            },
            'message' => 'Le nom ne peut contenir que des lettres, espaces, tirets et points'
        ]);

    // Validation du prénom (permettre les caractères français)
    $validator
        ->requirePresence('prenom', true, 'Le prénom est obligatoire')
        ->notEmptyString('prenom', 'Le prénom ne peut pas être vide')
        ->minLength('prenom', 2, 'Le prénom doit contenir au moins 2 caractères')
        ->maxLength('prenom', 50, 'Le prénom ne peut pas dépasser 50 caractères')
        ->add('prenom', 'custom', [
            'rule' => function ($value) {
                return (bool) preg_match('/^[a-zA-ZàâäéèêëîïôöûùüÿæœÀÂÄÉÈÊËÎÏÔÖÛÙÜŸÆŒ\s\-\.]+$/u', $value);
            },
            'message' => 'Le prénom ne peut contenir que des lettres, espaces, tirets et points'
        ]);

    // Validation du genre (adapter aux valeurs du formulaire)
    $validator
        ->requirePresence('genre', true, 'Le genre est obligatoire')
        ->inList('genre', ['M', 'F', 'X'], 'Veuillez sélectionner un genre valide');

    // Validation de la date de naissance
    $validator
        ->requirePresence('date_naissance', true, 'La date de naissance est obligatoire')
        ->date('date_naissance', ['ymd'], 'Format de date invalide (YYYY-MM-DD)')
        ->add('date_naissance', 'validAge', [
            'rule' => function ($value, $context) {
                if (empty($value)) return false;
                try {
                    $birthDate = new DateTime($value);
                    $today = new DateTime();
                    $age = $today->diff($birthDate)->y;
                    return $age >= 1 && $age <= 100;
                } catch (Exception $e) {
                    return false;
                }
            },
            'message' => 'L\'âge doit être entre 10 et 100 ans'
        ]);

    // Validation de la catégorie (adapter aux valeurs du formulaire
     foreach ($categorie as $value => $label){
         $validCategories[] = $value;
     }

    $validator
        ->requirePresence('categorie', true, 'La catégorie est obligatoire')
        ->inList('categorie', $validCategories, 'Veuillez sélectionner une catégorie valide');


    // Validation du club (optionnel)
    $validator
        ->allowEmptyString('club')
        ->maxLength('club', 100, 'Le nom du club ne peut pas dépasser 100 caractères')
        ->add('club', 'custom', [
            'rule' => function ($value) {
                if (empty($value)) return true;
                return (bool) preg_match('/^[a-zA-ZàâäéèêëîïôöûùüÿæœÀÂÄÉÈÊËÎÏÔÖÛÙÜŸÆŒ0-9\s\-\.]+$/u', $value);
            },
            'message' => 'Le nom du club contient des caractères non autorisés'
        ]);

    // Validation des données
    $data = $_POST;
    $errors = getValidationErrors($validator, $data);

    // Si pas d'erreurs, traiter l'inscription
    if (empty($errors)) {
        // Ici vous pouvez ajouter votre logique de sauvegarde
        // Par exemple : insertion en base de données, envoi d'email, etc.

        // Connexion à la base de données
        $dbPath = './db.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       // dd($data);

        // Préparer la requête d'insertion
        $insertSQL = "INSERT INTO participants (nom, prenom, sexe, epreuve, date_naissance, nationalite, club) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($insertSQL);
        $nom = trim($data['nom'] ?? 'Doe');
        $prenom = trim($data['prenom'] ?? 'John');
        $sexe = strtoupper(trim($data['genre'] ?? 'X'));
        $epreuve = trim($data['categorie'] ?? '6km');
        $date_recup = trim($data['date_naissance'] ?? '1900-01-01');
        $dateNaissance = DateTime::createFromFormat('Y-m-d', $date_recup);
        $nationalite = trim($data['nationalite'] ?? 'BE');
        $club = trim($data['club'] ?? 'TOTO');
        $stmt->execute([$nom, $prenom, $sexe, $epreuve, $dateNaissance->format('Y-m-d'), $nationalite, $club]);


        echo '<div class="success">
            ✅ Inscription enregistrée avec succès pour ' . htmlspecialchars($data['nom']) . ' ' . htmlspecialchars($data['prenom']) . '!
            <br><br>
            <strong>Détails de l\'inscription :</strong><br>
            - Genre : ' . htmlspecialchars($data['genre']) . '<br>
            - Date de naissance : ' . htmlspecialchars($data['date_naissance']) . '<br>
            - Catégorie : ' . htmlspecialchars($data['categorie']) . '<br>
            - Nationalité : ' . htmlspecialchars($data['nationalite']) . '<br>';

        if (!empty($data['club'])) {
            echo '- Club : ' . htmlspecialchars($data['club']) . '<br>';
        }

        echo '</div>';
        echo '<script>';
        echo ' setTimeout(function() { ';
        echo ' window.location.href = "index.php";';
        echo ' }, 2000);';
        echo '</script>';


    } else {
        // Affichage des erreurs
        echo '<div class="errors">
            <h3>❌ Erreurs de validation :</h3>
            <ul>';

        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }

        echo '</ul>
        </div>';
    }

} else {
    // Réponse vide si pas de données POST (pour HTMX)
    echo '<div class="info">Aucune donnée reçue</div>';
}