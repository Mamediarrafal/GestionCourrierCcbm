<?php
// Script to add 'division' column to 'imputation' table
require_once 'config.php'; // Assuming config.php has DB connection details

try {
    $db = new PDODb($db_host, $db_user, $db_pass, $db_name, $db_port);
    
    // Check if column exists
    $columns = $db->rawQuery("SHOW COLUMNS FROM imputation LIKE 'division'");
    if (empty($columns)) {
        // Add the column
        $sql = "ALTER TABLE imputation ADD COLUMN division VARCHAR(255) DEFAULT NULL";
        $db->rawQuery($sql);
        echo "Column 'division' added successfully to 'imputation' table.\n";
    } else {
        echo "Column 'division' already exists in 'imputation' table.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
