<?php
// Database configuration using PDO
$host = "localhost";       // Server host
$dbname = "computer_shop"; // Database name
$username = "root";        // Default XAMPP username
$password = "";            // Default XAMPP password is empty

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Show confirmation message ONLY when dbconfig.php is run directly
    if (basename($_SERVER['PHP_SELF']) == "dbconfig.php") {
        echo "✅ Database connection successful!!";
    }
} catch (PDOException $e) {
    // Show error message if connection fails
    die("❌ Database connection failed: " . $e->getMessage());
}
?>
