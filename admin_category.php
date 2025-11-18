<?php
require_once 'auth_check.php';
// On inclut le fichier qui contient la logique de gestion (CRUD).
require_once 'crud_categorie.php';

// Variable pour stocker les messages de feedback à l'utilisateur.
$message = '';

// On vérifie si la page a été appelée suite à la soumission d'un formulaire (méthode POST).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $key = trim($_POST['key'] ?? '');
    $label = trim($_POST['label'] ?? '');

    // On traite l'action demandée (créer, mettre à jour, supprimer).
    switch ($action) {
        case 'create':
            if ($key && $label) {
                if (createCategory($key, $label)) {
                    $message = "Succès : La catégorie '$label' a été ajoutée.";
                } else {
                    $message = "Erreur : La clé '$key' existe déjà ou est invalide.";
                }
            } else {
                $message = "Erreur : La clé et le libellé sont obligatoires pour créer une catégorie.";
            }
            break;

        case 'update':
            if ($key && $label) {
                if (updateCategory($key, $label)) {
                    $message = "Succès : La catégorie '$label' a été mise à jour.";
                } else {
                    $message = "Erreur : La catégorie avec la clé '$key' n'a pas pu être mise à jour (elle n'existe peut-être pas).";
                }
            } else {
                $message = "Erreur : La clé et le libellé sont obligatoires pour mettre à jour.";
            }
            break;

        case 'delete':
            if ($key) {
                if (deleteCategory($key)) {
                    $message = "Succès : La catégorie avec la clé '$key' a été supprimée.";
                } else {
                    $message = "Erreur : La catégorie avec la clé '$key' n'a pas pu être supprimée (elle n'existe peut-être pas).";
                }
            } else {
                $message = "Erreur : La clé est requise pour la suppression.";
            }
            break;

        default:
            $message = "Action non reconnue.";
    }
}

// On lit les catégories pour les afficher dans le tableau.
$categories = readCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration des Catégories</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; max-width: 900px; margin: 40px auto; color: #333; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        table, th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f8f8; }
        tr:nth-child(even) { background-color: #fdfdfd; }
        h1, h2 { color: #111; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .form-container { background-color: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #eee; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input[type="text"] { width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box; margin-bottom: 15px; }
        button { padding: 10px 15px; border: none; border-radius: 4px; color: white; cursor: pointer; }
        button[type="submit"] { background-color: #007bff; }
        button[type="button"] { background-color: #6c757d; }
        .actions form { display: inline-block; }
        .actions button { background-color: #dc3545; font-size: 0.9em; padding: 5px 10px; }
        .actions .edit-btn { background-color: #ffc107; color: #212529; margin-left: 5px; }
        .message { padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid; }
        .message.success { background-color: #d4edda; border-color: #c3e6cb; color: #155724; }
        .message.error { background-color: #f8d7da; border-color: #f5c6cb; color: #721c24; }
    </style>
</head>
<body>

<h1>Administration des Catégories</h1>

<?php if ($message): ?>
    <div class="message <?php echo strpos($message, 'Erreur') === 0 ? 'error' : 'success'; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<h2>Liste des catégories existantes</h2>
<table>
    <thead>
    <tr>
        <th>Clé (value)</th>
        <th>Libellé (texte affiché)</th>
        <th style="width: 200px;">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $key => $label): ?>
        <tr>
            <td><?php echo htmlspecialchars($key); ?></td>
            <td><?php echo htmlspecialchars($label); ?></td>
            <td class="actions">
                <form method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="key" value="<?php echo htmlspecialchars($key); ?>">
                    <button type="submit">Supprimer</button>
                </form>
                <button class="edit-btn" onclick="fillFormForEdit('<?php echo htmlspecialchars(addslashes($key)); ?>', '<?php echo htmlspecialchars(addslashes($label)); ?>')">Modifier</button>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div class="form-container">
    <h2 id="formTitle">Ajouter une nouvelle catégorie</h2>
    <form method="post" id="categoryForm">
        <input type="hidden" name="action" id="actionField" value="create">

        <label for="key">Clé (identifiant unique, ex: `ma_nouvelle_cat`)</label>
        <input type="text" name="key" id="keyField" required>

        <label for="label">Libellé (texte qui sera affiché)</label>
        <input type="text" name="label" id="labelField" required>

        <button type="submit" id="submitButton">Ajouter la catégorie</button>
        <button type="button" onclick="resetForm()">Annuler</button>
    </form>
</div>

<script>
    function fillFormForEdit(key, label) {
        document.getElementById('formTitle').textContent = "Modifier la catégorie";
        document.getElementById('actionField').value = 'update';
        document.getElementById('keyField').value = key;
        document.getElementById('keyField').readOnly = true; // La clé ne doit pas être modifiée
        document.getElementById('labelField').value = label;
        document.getElementById('submitButton').textContent = 'Mettre à jour';
        window.scrollTo(0, document.body.scrollHeight); // Fait défiler la page vers le formulaire
    }

    function resetForm() {
        document.getElementById('formTitle').textContent = "Ajouter une nouvelle catégorie";
        document.getElementById('actionField').value = 'create';
        document.getElementById('keyField').value = '';
        document.getElementById('keyField').readOnly = false;
        document.getElementById('labelField').value = '';
        document.getElementById('submitButton').textContent = 'Ajouter la catégorie';
    }
</script>

</body>
</html>
