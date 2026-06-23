<?php
session_start();
require_once "../config/database.php";

// Access Control - Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resident Dashboard - San Dionisio Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Specific styles for the Resident Dashboard sections */
        .dashboard-section {
            background: #f8f9fa;
            border: 1px solid #e1e4e8;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .dashboard-section h3 {
            margin-top: 0;
            color: #2c5985;
            border-bottom: 2px solid #e1e4e8;
            padding-bottom: 10px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        /* Action Buttons Styling */
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .btn-emergency {
            background: #c0392b; /* Distinct red for emergencies */
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            transition: 0.3s;
        }
        .btn-emergency:hover { background: #a93226; }
        
        .btn-report {
            background: #f39c12; /* Warning orange for standard reports */
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            transition: 0.3s;
        }
        .btn-report:hover { background: #d68910; }
    </style>
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card">
        <h2 style="margin-bottom: 20px; color: #333;">Resident Dashboard</h2>

        <div class="dashboard-section">
            <h3>Announcements</h3>
            <p><strong>New Barangay Health Ordinance Posted.</strong> Please review the updated guidelines on community health protocols and sanitation drives at the barangay hall to ensure community safety.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div class="dashboard-section" style="margin-bottom: 0;">
                <h3>Health Advisory</h3>
                <p style="color: #c0392b; margin-bottom: 5px;"><strong>Free Vaccination Drive</strong></p>
                <p style="font-size: 14px;">Available at the San Dionisio Health Center this weekend from 8:00 AM to 5:00 PM. Walk-ins are welcome.</p>
            </div>
            
            <div class="dashboard-section" style="margin-bottom: 0;">
                <h3>Emergency Hotline Updates</h3>
                <ul style="list-style-type: none; padding: 0; font-size: 14px; line-height: 1.8;">
                    <li><strong>Police:</strong> (8)-XXX-XXXX</li>
                    <li><strong>Fire:</strong> (8)-XXX-XXXX</li>
                    <li><strong>Health Center:</strong> (8)-XXX-XXXX</li>
                </ul>
            </div>
        </div>

       <div class="dashboard-section" style="margin-bottom: 0;">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="health_concern.php" class="btn-report" style="background: #2c5985;">Report Health Concern</a>
                <a href="incident.php" class="btn-report">Report Incident</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>