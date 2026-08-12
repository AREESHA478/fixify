<?php
// create_service.php
session_start();
require_once 'db_connection.php';

// 1. Role Authorization
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'service_provider') {
    die("Access Denied: Only service providers can create services.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $provider_id = $_SESSION['user_id'];

    // 2. Validation
    $errors = [];
    if (empty($title)) $errors[] = "Title is required.";
    if (empty($price)) $errors[] = "Price is required.";
    if (empty($category_id)) $errors[] = "Category is required.";

    // 3. File Upload Handling
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_size = $_FILES['image']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_exts = ['jpg', 'jpeg', 'png'];
        if (!in_array($file_ext, $allowed_exts)) {
            $errors[] = "Invalid file type. Only JPG, JPEG, and PNG are allowed.";
        }
        if ($file_size > 2 * 1024 * 1024) { // 2MB Limit
            $errors[] = "File size exceeds 2MB limit.";
        }

        if (empty($errors)) {
            $upload_dir = '../uploads/services/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $image_name = uniqid('svc_', true) . '.' . $file_ext;
            move_uploaded_file($file_tmp, $upload_dir . $image_name);
        }
    }

    // 4. Database Insertion
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO services (provider_id, title, description, price, category_id, image, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$provider_id, $title, $description, $price, $category_id, $image_name]);
            
            echo "Success: Service created successfully!";
        } catch (\PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        foreach ($errors as $error) echo "Error: $error<br>";
    }
}
?>
