<?php
session_start();
require_once "../config/database.php";

// Access Control - Only Admins allowed
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status"])) {
    $report_id = $_POST["report_id"];
    $new_status = htmlspecialchars($_POST["status"]);
    
    $stmt = $pdo->prepare("UPDATE incidents SET status = ? WHERE report_id = ?");
    $stmt->execute([$new_status, $report_id]);
    
    // Refresh the page to show the updated status
    header("Location: incidents.php");
    exit();
}

// Fetch all incidents from the database
$incidents = $pdo->query("SELECT * FROM incidents ORDER BY date_reported DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Incidents - Barangay Health System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
        }
        .status-resolved { color: #27ae60; font-weight: bold; }
        .status-pending { color: #f39c12; font-weight: bold; }
        select {
            padding: 6px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .btn-update {
            padding: 6px 12px;
            background: #2c5985;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-weight: bold;
        }
        .btn-update:hover {
            background: #1a3a5a;
        }
    </style>
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom: 20px; color: #333;">Health Concerns & Incident Reports</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date Reported</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($incidents) > 0): ?>
                    <?php foreach ($incidents as $inc): ?>
                    <tr>
                        <td>#<?php echo $inc['report_id']; ?></td>
                        <td><?php echo date("M d, Y h:i A", strtotime($inc['date_reported'])); ?></td>
                        <td><?php echo htmlspecialchars($inc['description']); ?></td>
                        <td>
                            <?php
                            $status = htmlspecialchars($inc['status']);
                            // Apply color coding based on status
                            $statusClass = (strtolower($status) === 'resolved') ? 'status-resolved' : 'status-pending';
                            echo "<span class='$statusClass'>$status</span>";
                            ?>
                        </td>
                        <td>
                            <form method="POST" style="display: flex; gap: 10px; align-items: center;">
                                <input type="hidden" name="report_id" value="<?php echo $inc['report_id']; ?>">
                                <select name="status">
                                    <option value="Pending" <?php if($status === 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Resolved" <?php if($status === 'Resolved') echo 'selected'; ?>>Resolved</option>
                                </select>
                                <button type="submit" name="update_status" class="btn-update">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">No incidents reported yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>