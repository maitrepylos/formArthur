<?php
//require_once 'auth_check.php';
// Fichier contenant la logique CRUD pour les catégories.

// On définit le chemin vers notre fichier de stockage.
const CATEGORIES_FILE = 'categories.json';

/**
 * Lit les catégories depuis le fichier JSON.
 * Si le fichier n'existe pas, il est créé avec les données initiales.
 * @return array Le tableau des catégories.
 */
function readCategories(): array {
    if (!file_exists(CATEGORIES_FILE)) {
        // Données par défaut si le fichier n'existe pas
        $initialData = [
            "ultra_6000" => "Ultra 6000",
            "ultra_4000" => "Ultra 4000",
            "ultra_3000" => "Ultra 3000",
            "ultra_6000_duo" => "Ultra 6000 Duo",
            "ultra_4000_duo" => "Ultra 4000 Duo",
            "ultra_3000_duo" => "Ultra 3000 Duo"
        ];
        saveCategories($initialData);
        return $initialData;
    }
    $data = file_get_contents(CATEGORIES_FILE);
    return json_decode($data, true) ?: [];
}

/**
 * Sauvegarde le tableau des catégories dans le fichier JSON.
 * @param array $categories Le tableau à sauvegarder.
 */
function saveCategories(array $categories): void {
    // ksort trie le tableau par ses clés, ce qui maintient un ordre prévisible.
    ksort($categories);
    // JSON_PRETTY_PRINT rend le fichier JSON plus lisible.
    file_put_contents(CATEGORIES_FILE, json_encode($categories, JSON_PRETTY_PRINT));
}

/**
 * Ajoute une nouvelle catégorie.
 * @param string $key L'identifiant (valeur de l'option).
 * @param string $label Le texte à afficher.
 * @return bool Retourne true si l'ajout a réussi, false si la clé existe déjà.
 */
function createCategory(string $key, string $label): bool {
    $categories = readCategories();
    if (isset($categories[$key])) {
        return false; // La catégorie existe déjà.
    }
    $categories[$key] = $label;
    saveCategories($categories);
    return true;
}

/**
 * Met à jour le libellé d'une catégorie.
 * @param string $key La clé de la catégorie à modifier.
 * @param string $newLabel Le nouveau libellé.
 * @return bool True si la mise à jour a réussi, false si la clé n'existe pas.
 */
function updateCategory(string $key, string $newLabel): bool {
    $categories = readCategories();
    if (!isset($categories[$key])) {
        return false; // La catégorie n'existe pas.
    }
    $categories[$key] = $newLabel;
    saveCategories($categories);
    return true;
}

/**
 * Supprime une catégorie.
 * @param string $key La clé de la catégorie à supprimer.
 * @return bool True si la suppression a réussi, false si la clé n'existe pas.
 */
function deleteCategory(string $key): bool {
    $categories = readCategories();
    if (!isset($categories[$key])) {
        return false; // La catégorie n'existe pas.
    }
    unset($categories[$key]);
    saveCategories($categories);
    return true;
}

