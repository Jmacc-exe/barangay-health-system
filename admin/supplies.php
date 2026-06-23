<?php
session_start();
require_once "../config/database.php";

// Access Control
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Handle the Search functionality
$searchQuery = "";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = htmlspecialchars(trim($_GET['search']));
    $stmt = $pdo->prepare("SELECT * FROM inventory WHERE item_name LIKE ? ORDER BY item_name ASC");
    $stmt->execute(["%$searchQuery%"]);
} else {
    // If no search, fetch all items
    $stmt = $pdo->query("SELECT * FROM inventory ORDER BY item_name ASC");
}
$supplies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medical Supply Inventory</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Specific layout styles to match your wireframe */
        .controls-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .search-bar {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .search-bar input {
            margin: 0; /* Override the default margin from style.css */
            width: 250px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            margin-top: 10px;
        }
        th, td {
            border: 2px solid #ddd;
            padding: 15px;
        }
        th {
            background-color: #f8f9fa;
        }
        .status-available { color: #27ae60; font-weight: bold; }
        .status-low { color: #f39c12; font-weight: bold; }
    </style>
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom: 20px; color: #333;">Medical Supply Inventory</h2>
        
        <div class="controls-row">
            <a href="add_supply.php" class="btn-submit" style="text-decoration: none; display: inline-block; width: auto; padding: 10px 20px;">Add Supply</a>
            
            <form method="GET" class="search-bar">
                <label for="search" style="font-weight: bold;">Search:</label>
                <input type="text" name="search" id="search" placeholder="Type here..." value="<?php echo $searchQuery; ?>">
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Supply Name</th>
                    <th>Quantity</th>
                    <th>Expiry</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($supplies) > 0): ?>
                    <?php foreach ($supplies as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td><?php echo htmlspecialchars($item['expiry']); ?></td>
                            <td>
                                <?php 
                                    $status = htmlspecialchars($item['status']); 
                                    // Make "Low Stock" display in a warning color
                                    if (strtolower($status) === 'low stock') {
                                        echo "<span class='status-low'>$status</span>";
                                    } else {
                                        echo "<span class='status-available'>$status</span>";
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="padding: 20px;">No supplies found in the database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>