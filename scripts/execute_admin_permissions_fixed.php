<?php
/**
 * Script pour exécuter les permissions admin via SQL
 */

// Inclure les fichiers de configuration nécessaires
require_once 'config.php';
require_once 'app/models/PDODb.php';

// Initialiser la base de données
$db = new PDODb(DB_TYPE, DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT, DB_CHARSET);

// Lire le fichier SQL
$sql_content = file_get_contents('grant_admin_full_access.sql');

if (!$sql_content) {
    die("Erreur: Impossible de lire le fichier SQL\n");
}

// Diviser le SQL en commandes individuelles
$sql_commands = explode(';', $sql_content);
$commands_executed = 0;

echo "Exécution des commandes SQL pour donner un accès complet à l'administrateur...\n\n";

foreach ($sql_commands as $sql) {
    $sql = trim($sql);

    // Ignorer les lignes vides et les commentaires
    if (empty($sql) || strpos($sql, '--') === 0) {
        continue;
    }

    try {
        $result = $db->rawQuery($sql);

        if ($result !== false) {
            $commands_executed++;
            echo "✓ Commande exécutée avec succès\n";
        } else {
            echo "✗ Erreur lors de l'exécution: " . $db->getLastError() . "\n";
        }
    } catch (Exception $e) {
        echo "✗ Exception: " . $e->getMessage() . "\n";
    }
}

echo "\n=== RÉSUMÉ ===\n";
echo "Total des commandes exécutées: {$commands_executed}\n";

// Vérifier les permissions ajoutées
echo "\n=== VÉRIFICATION ===\n";
$permissions_count = $db->where('role_id', 1)->getValue('role_permissions', 'COUNT(*)');
echo "Nombre de permissions pour le rôle Administrateur: {$permissions_count}\n";

// Lister les utilisateurs administrateurs
echo "\n=== UTILISATEURS ADMINISTRATEURS ===\n";
$admin_users = $db->where('user_role_id', 1)->get('user');

foreach ($admin_users as $user) {
    echo "✓ {$user['identification']} (ID: {$user['iduser']}, Login: {$user['login']})\n";
}

echo "\nL'administrateur a maintenant un accès complet à toutes les fonctionnalités du système !\n";
?>
