<?php
require 'dbconfig.php';

// Query all products
$sql = "SELECT * FROM Products";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Render results in HTML table
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th></tr>";
foreach ($rows as $row) {
    echo "<tr>
            <td>{$row['product_id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['category']}</td>
            <td>{$row['price']}</td>
            <td>{$row['stock']}</td>
          </tr>";
}
echo "</table>";
?>
