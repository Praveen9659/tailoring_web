<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$design_id = $_GET['id'];

// Fetch design to get image path
$stmt = $pdo->prepare("SELECT * FROM designs WHERE id = ?");
$stmt->execute([$design_id]);
$design = $stmt->fetch(PDO::FETCH_ASSOC);

if ($design) {
    // Delete image file
    if (file_exists('../' . $design['image_path'])) {
        unlink('../' . $design['image_path']);
    }
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM designs WHERE id = ?");
    $stmt->execute([$design_id]);
}

header('Location: dashboard.php?success=1');
exit;
?>