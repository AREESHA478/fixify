<?php
// get_provider_services.php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    die("Access Denied: Please login first.");
}

$provider_id = $_SESSION['user_id'];

try {
    $sql = "SELECT s.*, c.name as category_name 
            FROM services s
            JOIN categories c ON s.category_id = c.id
            WHERE s.provider_id = ?
            ORDER BY s.updated_at DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$provider_id]);
    $services = $stmt->fetchAll();
    
    foreach ($services as $service) {
        echo "<h4>" . htmlspecialchars($service['title']) . "</h4>";
        echo "<p>Category: " . htmlspecialchars($service['category_name']) . "</p>";
        echo "<p>Price: Rs. " . number_format($service['price'], 2) . "</p>";
        echo "<a href='update_service.php?id=" . $service['id'] . "'>Edit</a> | ";
        echo "<a href='delete_service.php?id=" . $service['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
        echo "<hr>";
    }
} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
