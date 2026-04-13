<?php
require 'dbconfig.php';

// Update stock of product with ID 1
$sql = "UPDATE Products SET stock = ? WHERE product_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([25, 1]);

echo "Product stock updated successfully!";
?>
