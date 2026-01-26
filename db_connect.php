<?php 
$host = 'localhost:3308';
$dbname = 'free_money_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connected successfully!"; // This will show if connection works
} catch (PDOException $e) {
    echo "✗ Connection failed: " . $e->getMessage(); // Shows detailed error
    die();
}
?>