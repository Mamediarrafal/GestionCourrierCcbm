au<?php
/**
 * Script simplifié pour corriger les droits d'accès admin dans la table droit_lister
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../' . MODELS_DIR . 'PDODb.php';

// Connexion à la base de données
$db = new PDODb(DB_TYPE, DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT, DB_CHARSET);

echo "=== CORRECTION DES DROITS D'ACCÈS ADMIN ===\n\n";

// 1. Vérifier le contenu actuel de droit_lister
echo "1. Contenu actuel de la table droit_lister:\n";
$droit_lister = $db->get("droit_lister");
echo "Nombre total de droits: " . count($droit_lister) . "\n";
foreach($droit_lister as $droit) {
    echo "- ID: {$droit['iddroit_lister']}, Role: {$droit['roles']}, État: {$droit['etat_courrier']}\n";
}
echo "\n";

// 2. Supprimer les anciens droits admin
echo "2. Suppression des anciens droits admin...\n";
$db->where("roles", 1);
$deleted = $db->delete("droit_lister");
echo "Droits admin supprimés: $deleted\n\n";

// 3. Ajouter les droits admin pour tous les états
echo "3. Ajout des droits admin pour tous les états...\n";

// Récupérer tous les états existants
$etats = $db->get("etat");
foreach($etats as $etat) {
    $data = array(
        "roles" => 1, // Administrateur
        "etat_courrier" => $etat['idetat']
    );
    $db->insert("droit_lister", $data);
    echo "- Ajouté droit pour l'administrateur (role 1) - État {$etat['idetat']}: {$etat['etat']}\n";
}

// 4. Ajouter aussi un droit générique avec "*"
echo "4. Ajout d'un droit générique pour l'admin...\n";
$data = array(
    "roles" => 1,
    "etat_courrier" => 0 // 0 pour indiquer tous les états
);
$db->insert("droit_lister", $data);
echo "- Ajouté droit générique pour l'administrateur\n\n";

// 5. Vérifier le résultat
echo "5. Vérification du résultat:\n";
$droit_lister = $db->get("droit_lister");
echo "Nombre total de droits: " . count($droit_lister) . "\n";
foreach($droit_lister as $droit) {
    echo "- ID: {$droit['iddroit_lister']}, Role: {$droit['roles']}, État: {$droit['etat_courrier']}\n";
}

echo "\n=== CORRECTION TERMINÉE ===\n";
echo "L'administrateur devrait maintenant pouvoir voir tous les courriers !\n";
?>
