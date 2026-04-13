<?php
require 'dbconfig.php';

// Prepare query to fetch one customer by ID
$stmt = $pdo->prepare("SELECT * FROM Customers WHERE customer_id = ?");
$stmt->execute([1]);

// Fetch single row
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Print result
echo "<pre>";
print_r($row);
echo "</pre>";
?>
