<?php
session_start();
include('../includes/dbconnect.php');

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: /tms/user/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $package_id = intval($_GET['id']);

    // First, get the image name to delete the file from the server
    $stmt = $conn->prepare("SELECT image FROM packages WHERE id = ?");
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $package = $result->fetch_assoc();
    $stmt->close();

    if ($package && $package['image'] && $package['image'] !== 'default.jpg') {
        $image_path = "../assets/images/" . $package['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Now, delete the record from the database
    $stmt = $conn->prepare("DELETE FROM packages WHERE id = ?");
    $stmt->bind_param("i", $package_id);

    if ($stmt->execute()) {
        header("Location: manage-packages.php");
        exit();
    } else {
        echo "Error deleting record: " . htmlspecialchars($stmt->error);
    }
    $stmt->close();
} else {
    header("Location: manage-packages.php");
    exit();
}
