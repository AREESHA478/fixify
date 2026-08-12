<?php
// delete_service.php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) die("Access Denied.");

$provider_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$service_id = $_GET['id'] ?? null;

if (!$service_id) die("Service ID missing.");

try {
    // 1. Ownership or Admin Check
    $stmt = $pdo->prepare("SELECT provider_id, image FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch();

    if (!$service || ($service['provider_id'] != $provider_id && $user_role !== 'admin')) {
        die("Unauthorized: You do not have permission to delete this service.");
    }

    // 2. Delete Image from Server
    if ($service['image'] && file_exists('../uploads/services/' . $service['image'])) {
        unlink('../uploads/services/' . $service['image']);
    }

    // 3. Delete from Database
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$service_id]);

    echo "Success: Service deleted successfully!";
} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
