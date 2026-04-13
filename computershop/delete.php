<?php
require 'dbconfig.php';

// First delete order_items linked to the customer's orders
$sql = "DELETE oi FROM Order_Items oi
        JOIN Orders o ON oi.order_id = o.order_id
        WHERE o.customer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([2]);

// Then delete orders linked to the customer
$sql = "DELETE FROM Orders WHERE customer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([2]);

// Finally delete the customer
$sql = "DELETE FROM Customers WHERE customer_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([2]);

echo "Customer and related records deleted successfully!";
?>
