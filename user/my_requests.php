<?php
session_start();
require_once "../config/database.php";

// Access Control - Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

// Fetch requests that belong to the logged-in user
// We use LIKE to find their name inside the description text we formatted earlier
$user_name = $_SESSION["name"] ?? '';
$search_pattern = "%Reported by: " . $user_name . "%";

$stmt = $pdo->prepare("SELECT * FROM incidents WHERE description LIKE ? ORDER BY date_reported DESC");
$stmt->execute([$search_pattern]);
$my_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Requests - San Dionisio Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #e1e4e8;
            padding: 15px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            color: #2c5985;
        }
        .status-resolved { color: #27ae60; font-weight: bold; background: #d5f5e3; padding: 5px 10px; border-radius: 4px; display: inline-block; }
        .status-pending { color: #f39c12; font-weight: bold; background: #fdebd0; padding: 5px 10px; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom: 10px; color: #333;">My Submitted Requests</h2>
        <p style="color: #555; margin-bottom: 20px;">Track the status of the health concerns and incidents you have reported to the barangay.</p>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 65%;">Report Details</th>
                    <th style="width: 20%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($my_requests) > 0): ?>
                    <?php foreach ($my_requests as $req): ?>
                    <tr>
                        <td>
                            <strong><?php echo date("M d, Y", strtotime($req['date_reported'])); ?></strong><br>
                            <span style="font-size: 12px; color: #777;"><?php echo date("h:i A", strtotime($req['date_reported'])); ?></span>
                        </td>
                        <!-- nl2br keeps the line breaks we added in the previous forms -->
                        <td style="line-height: 1.5; color: #444;">
                            <?php echo nl2br(htmlspecialchars($req['description'])); ?>
                        </td>
                        <td>
                            <?php
                            $status = htmlspecialchars($req['status']);
                            $statusClass = (strtolower($status) === 'resolved') ? 'status-resolved' : 'status-pending';
                            echo "<span class='$statusClass'>$status</span>";
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 30px; color: #777;">
                            You haven't submitted any reports or health concerns yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>