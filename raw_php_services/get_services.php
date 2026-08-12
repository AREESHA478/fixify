<?php
// get_services.php
require_once 'db_connection.php';

try {
    // Join with Users and Categories to show donor name and category name
    $sql = "SELECT s.*, u.name as provider_name, c.name as category_name 
            FROM services s
            JOIN users u ON s.provider_id = u.id
            JOIN categories c ON s.category_id = c.id
            ORDER BY s.created_at DESC";
            
    $stmt = $pdo->query($sql);
    $services = $stmt->fetchAll();
    
    foreach ($services as $service) {
        echo "<h3>" . htmlspecialchars($service['title']) . "</h3>";
        echo "<p>Provider: " . htmlspecialchars($service['provider_name']) . "</p>";
        echo "<p>Category: " . htmlspecialchars($service['category_name']) . "</p>";
        echo "<p>Price: Rs. " . number_format($service['price'], 2) . "</p>";
        if ($service['image']) {
            echo "<img src='../uploads/services/" . htmlspecialchars($service['image']) . "' width='200'>";
        }
        echo "<hr>";
    }
} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
