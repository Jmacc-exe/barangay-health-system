<?php
session_start();
require_once "../config/database.php";

// Access Control
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Fetch Data
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'resident'")->fetchColumn();
$activeIncidents = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status = 'Pending'")->fetchColumn();
$lowStockItems = $pdo->query("SELECT COUNT(*) FROM inventory WHERE status = 'Low Stock'")->fetchColumn();

// Fetch Pending Health Concerns specifically
$pendingHealthConcerns = $pdo->query("SELECT COUNT(*) FROM incidents WHERE description LIKE 'HEALTH CONCERN%' AND status = 'Pending'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - San Dionisio Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Styling for the Recent Incidents Table */
        .incident-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .incident-table th, .incident-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .incident-table th {
            background-color: #f8f9fa;
            color: #2c5985;
            font-weight: bold;
        }
        /* Status Badges */
        .badge-pending { 
            background: #fdebd0; color: #f39c12; 
            padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 13px; display: inline-block; 
        }
        .badge-resolved { 
            background: #d5f5e3; color: #27ae60; 
            padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 13px; display: inline-block; 
        }
    </style>
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <!-- Admin Statistics Cards -->
    <div class="card">
        <h2 style="margin-bottom: 20px; color: #333;">Admin Dashboard</h2>
       <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <p><strong>Total Residents:</strong> <?php echo $totalUsers; ?></p>
            <p><strong>Pending Health Concerns:</strong> <?php echo $pendingHealthConcerns; ?></p>
            <p><strong>Active Incidents:</strong> <?php echo $activeIncidents; ?></p>
            <p><strong>Low Stock Supplies:</strong> <?php echo $lowStockItems; ?></p>
        </div>
    </div>

    <!-- Recent Incidents Section -->
    <div class="card">
        <h3 style="color: #333; margin-bottom: 10px;">Recent Incidents</h3>
        <table class="incident-table">
            <thead>
                <tr>
                    <th style="width: 75%;">Description</th>
                    <th style="width: 25%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $incidents = $pdo->query("SELECT * FROM incidents ORDER BY date_reported DESC LIMIT 3");
                foreach ($incidents as $inc): ?>
                <tr>
                    <!-- nl2br() formats the line breaks so it isn't one squished paragraph -->
                    <td style="line-height: 1.6; color: #444;">
                        <?php echo nl2br(htmlspecialchars($inc['description'])); ?>
                    </td>
                    <td>
                        <?php 
                        $status = htmlspecialchars($inc['status']); 
                        $badgeClass = (strtolower($status) === 'resolved') ? 'badge-resolved' : 'badge-pending';
                        echo "<span class='$badgeClass'>$status</span>";
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <p style="margin-top: 20px; text-align: center;">
            <a href="incidents.php" style="text-decoration: none; color: #2c5985; font-weight: bold;">View All Incidents &rarr;</a>
        </p>
    </div>
</div>

</body>
</html>