<?php
require 'db_connect.php';
$stmt = $pdo->query('DESCRIBE users');
foreach($stmt as $row) {
    echo $row['Field'] . ' ' . $row['Type'] . PHP_EOL;
}
?>