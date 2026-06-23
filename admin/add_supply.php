<?php
session_start();
require_once "../config/database.php";

// Access Control - Only Admins allowed
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize inputs
    $item_name = htmlspecialchars(trim($_POST["item_name"]));
    $quantity = (int) $_POST["quantity"];
    $expiry = $_POST["expiry"];
    $status = htmlspecialchars(trim($_POST["status"]));

    // Basic validation
    if (empty($item_name) || empty($quantity) || empty($expiry) || empty($status)) {
        $error = "Please fill in all fields.";
    } else {
        try {
            // Insert into the database
            $stmt = $pdo->prepare("INSERT INTO inventory (item_name, quantity, expiry, status) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$item_name, $quantity, $expiry, $status])) {
                $success = "Supply added successfully!";
            } else {
                $error = "Failed to add the supply. Please try again.";
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Supply - Barangay Health System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2 style="margin-bottom: 10px;">Add Medical Supply</h2>
        <p style="margin-bottom: 20px; color: #555;">Enter the details of the new inventory item.</p>

        <?php if ($error): ?>
            <div class="alert error" style="color: #c0392b; background: #fadbd8; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert success" style="color: #27ae60; background: #d5f5e3; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label style="font-weight: bold; display: block; margin-top: 10px;">Supply Name *</label>
            <input type="text" name="item_name" placeholder="e.g., Paracetamol" required>

            <label style="font-weight: bold; display: block; margin-top: 10px;">Quantity *</label>
            <input type="number" name="quantity" placeholder="e.g., 150" min="1" required>

            <label style="font-weight: bold; display: block; margin-top: 10px;">Expiry Date *</label>
            <input type="date" name="expiry" required>

            <label style="font-weight: bold; display: block; margin-top: 10px;">Status *</label>
            <select name="status" required style="width: 100%; padding: 15px; margin: 10px 0; border: 2px solid #ddd; border-radius: 8px; font-family: inherit;">
                <option value="Available">Available</option>
                <option value="Low Stock">Low Stock</option>
                <option value="Out of Stock">Out of Stock</option>
            </select>

            <button type="submit" class="btn-submit" style="margin-top: 15px; width: 100%;">Add to Inventory</button>
        </form>

        <p style="margin-top: 20px; text-align: center;">
            <a href="supplies.php" style="text-decoration: none; color: #2c5985; font-weight: bold;">&larr; Back to Inventory</a>
        </p>
    </div>
</div>

</body>
</html>