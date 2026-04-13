<?php
require 'dbconfig.php';

// Insert new product
$sql = "INSERT INTO Products (name, category, price, stock, supplier_id) VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(["Headset", "Accessories", 1500.00, 20, 1]);

echo "New product inserted successfully!";
?>
