<?php
require 'dbconfig.php';

// Same join but filter by customer name
$sql = "SELECT Orders.order_id, Customers.name AS customer, Products.name AS product, Order_Items.quantity
        FROM Orders
        JOIN Customers ON Orders.customer_id = Customers.customer_id
        JOIN Order_Items ON Orders.order_id = Order_Items.order_id
        JOIN Products ON Order_Items.product_id = Products.product_id
        WHERE Customers.name = 'John Doe'";

$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result);
echo "</pre>";
?>
