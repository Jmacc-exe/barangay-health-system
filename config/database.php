<?php
// config/database.php

$host = "localhost";
$dbname = "barangay_health_system";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function sanitize($data) {
    return htmlspecialchars(trim($data));
}

function logActivity($user_id, $activity, $module) {
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, activity, module) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $activity, $module]);
}
?>