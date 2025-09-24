<?php
/**
 * Script direct pour donner un accès complet à l'administrateur
 */

// Inclure les fichiers de configuration nécessaires
require_once 'config.php';
require_once 'app/models/PDODb.php';

// Initialiser la base de données
$db = new PDODb(DB_TYPE, DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT, DB_CHARSET);

echo "Donner un accès complet à l'administrateur...\n\n";

// Supprimer les permissions existantes pour le rôle admin
echo "Suppression des permissions existantes...\n";
$db->where('role_id', 1);
$db->delete('role_permissions');

// Liste complète des contrôleurs et leurs actions standards
$controllers_actions = [
    // Gestion des utilisateurs
    ['page_name' => 'user', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des rôles
    ['page_name' => 'roles', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des permissions de rôles
    ['page_name' => 'role_permissions', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des courriers
    ['page_name' => 'courrier', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield', 'list_par_niveau']],

    // Gestion des courriers sortants
    ['page_name' => 'courrier_sortant', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des imputations
    ['page_name' => 'imputation', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield', 'traitement_imputation']],

    // Gestion des imputations en retard
    ['page_name' => 'imputation_en_retard', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des imputations en attente
    ['page_name' => 'imputations_en_attente', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des transmissions
    ['page_name' => 'transmission', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des destinataires
    ['page_name' => 'destinataire', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des destinataires en retard
    ['page_name' => 'destinataires_en_retard', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des divisions
    ['page_name' => 'division', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des directions
    ['page_name' => 'direction', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des niveaux d'imputation
    ['page_name' => 'niveau_imputation', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des niveaux de priorité
    ['page_name' => 'niveau_de_priorite', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des expéditeurs
    ['page_name' => 'expediteur', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des projets de courrier
    ['page_name' => 'projet_de_courrier', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des états de projet de courrier
    ['page_name' => 'etat_projet_courrier', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des natures de courrier
    ['page_name' => 'nature_courrier', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des sens
    ['page_name' => 'sens', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des boîtes
    ['page_name' => 'boite', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des armoires
    ['page_name' => 'armoire', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des rangées
    ['page_name' => 'rangee', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des états
    ['page_name' => 'etat', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des états de transmission
    ['page_name' => 'etat_transmission', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des états d'imputation
    ['page_name' => 'etat_imputation', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des instructions
    ['page_name' => 'instructions', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des événements
    ['page_name' => 'evenement', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des logs d'application
    ['page_name' => 'app_logs', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des infos courrier
    ['page_name' => 'infos_courrier', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des droits de lister
    ['page_name' => 'droit_lister', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des droits de sélection
    ['page_name' => 'droit_select', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des rôles courrier
    ['page_name' => 'roles_courrier', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des traitements par expéditeur
    ['page_name' => 'traitementparexpediteur', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Gestion des traitements par utilisateur
    ['page_name' => 'traitementparuser', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Fonctionnalités spéciales du compte utilisateur
    ['page_name' => 'account', 'actions' => ['edit', 'changepassword']],

    // Gestionnaire de mots de passe
    ['page_name' => 'passwordmanager', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],

    // Détail maître
    ['page_name' => 'masterdetail', 'actions' => ['list', 'view', 'add', 'edit', 'delete', 'editfield']],
];

$permissions_added = 0;

// Ajouter toutes les permissions pour le rôle admin
foreach ($controllers_actions as $controller) {
    $page_name = $controller['page_name'];

    foreach ($controller['actions'] as $action) {
        $permission_data = [
            'role_id' => 1,
            'page_name' => $page_name,
            'action_name' => $action
        ];

        $result = $db->insert('role_permissions', $permission_data);

        if ($result) {
            $permissions_added++;
            echo "✓ Permission ajoutée: {$page_name}/{$action}\n";
        } else {
            echo "✗ Erreur lors de l'ajout: {$page_name}/{$action} - " . $db->getLastError() . "\n";
        }
    }
}

// Ajouter une permission générique avec * pour accès complet
$wildcard_permission = [
    'role_id' => 1,
    'page_name' => '*',
    'action_name' => '*'
];

$result = $db->insert('role_permissions', $wildcard_permission);
if ($result) {
    echo "✓ Permission générique ajoutée: */*\n";
    $permissions_added++;
} else {
    echo "✗ Erreur lors de l'ajout de la permission générique - " . $db->getLastError() . "\n";
}

echo "\n=== RÉSUMÉ ===\n";
echo "Total des permissions ajoutées: {$permissions_added}\n";
echo "L'administrateur a maintenant un accès complet à toutes les fonctionnalités du système.\n";

// Vérifier les utilisateurs administrateurs
echo "\n=== UTILISATEURS ADMINISTRATEURS ===\n";
$db->where('user_role_id', 1);
$admin_users = $db->get('user');

foreach ($admin_users as $user) {
    echo "✓ {$user['identification']} (ID: {$user['iduser']}, Login: {$user['login']})\n";
}

echo "\nLe script s'est exécuté avec succès !\n";
?>
