<?php
session_start();
// Include your database connection
require_once "../config/database.php";

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect data from the form
    $full_name = htmlspecialchars($_POST["name"]);
    $description = htmlspecialchars($_POST["desc"]);
    $user_id = $_SESSION["user_id"];

    try {
        // Prepare the SQL insert statement
        // Ensure you have a 'requests' table in your database for this
        $stmt = $pdo->prepare("INSERT INTO requests (user_id, full_name, description, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->execute([$user_id, $full_name, $description]);

        // Redirect with a success message
        echo "<script>alert('Emergency request submitted successfully!'); window.location.href='dashboard.php';</script>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>