<?php
// Script to fix 'division' column in imputation table
// Run this in the project root: php fix_imputation_division.php

// Include the project's DB class
require_once 'app/models/PDODb.php';

// Database configuration - adjust if needed based on your config
$db_host = '127.0.0.1';
$db_port = 3306;
$db_user = 'root';
$db_pass = ''; // Default for WAMP
$db_name = 'courrierccbm';

try {
    // Create PDODb instance
    $db = new PDODb($db_host, $db_user, $db_pass, $db_name, $db_port);
    
    // Check if column exists
    $columns = $db->rawQuery("SHOW COLUMNS FROM imputation LIKE 'division'");
    
    if (empty($columns)) {
        // Add the column
        $sql = "ALTER TABLE imputation ADD COLUMN division VARCHAR(255) DEFAULT NULL AFTER iduser";
        $result = $db->rawQuery($sql);
        
        if ($result) {
            echo "Colonne 'division' ajoutée avec succès à la table 'imputation'.\n";
        } else {
            echo "Erreur lors de l'ajout de la colonne.\n";
        }
    } else {
        echo "La colonne 'division' existe déjà dans la table 'imputation'.\n";
    }
    
    // Also add to courrier table if not exists, as per code
    $courrier_columns = $db->rawQuery("SHOW COLUMNS FROM courrier LIKE 'division'");
    if (empty($courrier_columns)) {
        $sql_courrier = "ALTER TABLE courrier ADD COLUMN division VARCHAR(255) DEFAULT NULL";
        $result_courrier = $db->rawQuery($sql_courrier);
        if ($result_courrier) {
            echo "Colonne 'division' ajoutée avec succès à la table 'courrier'.\n";
        } else {
            echo "Erreur lors de l'ajout de la colonne à 'courrier'.\n";
        }
    } else {
        echo "La colonne 'division' existe déjà dans la table 'courrier'.\n";
    }
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>
