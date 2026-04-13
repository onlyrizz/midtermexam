<?php
require 'dbconfig.php';

// Query all products
$stmt = $pdo->query("SELECT * FROM Products");

// Fetch all rows as associative array
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Print results in readable format
echo "<pre>";
print_r($rows);
echo "</pre>";
?>
