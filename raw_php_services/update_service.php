<?php
// update_service.php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) die("Access Denied.");

$provider_id = $_SESSION['user_id'];
$service_id = $_REQUEST['id'] ?? null;

if (!$service_id) die("Service ID missing.");

// 1. Ownership Check
$stmt = $pdo->prepare("SELECT provider_id, image FROM services WHERE id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

if (!$service || $service['provider_id'] != $provider_id) {
    die("Unauthorized: You do not own this service.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    // Input Validation
    if (empty($title) || empty($price)) die("Error: Missing required fields.");

    // Handle Optional Image Update
    $image_name = $service['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $new_image = uniqid('svc_', true) . '.' . $file_ext;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/services/' . $new_image)) {
            // Delete old image
            if ($service['image'] && file_exists('../uploads/services/' . $service['image'])) {
                unlink('../uploads/services/' . $service['image']);
            }
            $image_name = $new_image;
        }
    }

    try {
        $sql = "UPDATE services SET title = ?, description = ?, price = ?, image = ?, updated_at = NOW() WHERE id = ?";
        $pdo->prepare($sql)->execute([$title, $description, $price, $image_name, $service_id]);
        echo "Success: Service updated successfully!";
    } catch (\PDOException $e) {
        echo "Error updating record: " . $e->getMessage();
    }
}
?>
