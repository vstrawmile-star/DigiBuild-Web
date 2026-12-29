<?php
// Script to import db_data.sql into the database
require_once 'db_connect.php';

$sql = file_get_contents('db_data.sql');

try {
    $pdo->exec($sql);
    echo "Database imported successfully.";
} catch (PDOException $e) {
    echo "Error importing database: " . $e->getMessage();
}
?>