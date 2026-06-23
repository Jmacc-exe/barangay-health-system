<?php
session_start();
require_once "../config/database.php";

// Access Control - Only Admins allowed
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Fetch Report Statistics
$totalResidents = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'resident'")->fetchColumn();

$totalInventory = $pdo->query("SELECT SUM(quantity) FROM inventory")->fetchColumn() ?: 0;
$lowStockItems = $pdo->query("SELECT COUNT(*) FROM inventory WHERE status = 'Low Stock'")->fetchColumn();

$totalIncidents = $pdo->query("SELECT COUNT(*) FROM incidents")->fetchColumn();
$pendingIncidents = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status = 'Pending'")->fetchColumn();
$resolvedIncidents = $pdo->query("SELECT COUNT(*) FROM incidents WHERE status = 'Resolved'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>System Reports - Barangay Health System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .report-section { margin-bottom: 30px; }
        .report-section h3 { 
            border-bottom: 2px solid #2c5985; 
            padding-bottom: 10px; 
            margin-bottom: 15px; 
            color: #2c5985; 
        }
        .stat-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 15px; 
        }
        .stat-box { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 8px; 
            border: 1px solid #ddd; 
            text-align: center; 
        }
        .stat-box h4 { margin: 0 0 10px 0; color: #555; }
        .stat-box p { font-size: 24px; font-weight: bold; margin: 0; color: #333; }
        
        /* Print-specific styling to hide navigation and buttons when printing */
        @media print {
            .nav-container, .btn-print, .header-bar { display: none !important; }
            body { background: white; padding: 0; }
            .card { box-shadow: none; border: none; padding: 0; margin: 0; }
        }
    </style>
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #333;">System Overview Reports</h2>
            <button onclick="window.print()" class="btn-submit btn-print" style="width: auto; padding: 10px 20px; background: #2c5985;">Print Report</button>
        </div>

        <div class="report-section">
            <h3>Resident Demographics</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <h4>Total Registered Residents</h4>
                    <p><?php echo $totalResidents; ?></p>
                </div>
            </div>
        </div>

        <div class="report-section">
            <h3>Medical Supply Inventory</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <h4>Total Items in Stock</h4>
                    <p><?php echo $totalInventory; ?></p>
                </div>
                <div class="stat-box" style="border-color: #f39c12;">
                    <h4>Low Stock Alerts</h4>
                    <p style="color: #f39c12;"><?php echo $lowStockItems; ?></p>
                </div>
            </div>
        </div>

        <div class="report-section">
            <h3>Health Incidents & Emergencies</h3>
            <div class="stat-grid">
                <div class="stat-box">
                    <h4>Total Incidents Logged</h4>
                    <p><?php echo $totalIncidents; ?></p>
                </div>
                <div class="stat-box" style="border-color: #f39c12;">
                    <h4>Pending Responses</h4>
                    <p style="color: #f39c12;"><?php echo $pendingIncidents; ?></p>
                </div>
                <div class="stat-box" style="border-color: #27ae60;">
                    <h4>Resolved Cases</h4>
                    <p style="color: #27ae60;"><?php echo $resolvedIncidents; ?></p>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>