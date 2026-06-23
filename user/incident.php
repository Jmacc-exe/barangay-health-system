
<?php
session_start();
require_once "../config/database.php";

// Access Control - Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["name"]));
    $incident_type = htmlspecialchars(trim($_POST["incident_type"]));
    $description = htmlspecialchars(trim($_POST["description"]));

    if (empty($name) || empty($incident_type) || empty($description)) {
        $error = "Please fill out all fields.";
    } else {
        // Combine the inputs for the database description column
        $full_description = "INCIDENT (" . $incident_type . ")\nReported by: " . $name . "\nDetails: " . $description;

        try {
            // Insert into the incidents table with a default 'Pending' status
            $stmt = $pdo->prepare("INSERT INTO incidents (description, status) VALUES (?, 'Pending')");
            if ($stmt->execute([$full_description])) {
                $success = "Incident reported successfully. The barangay administration will look into this matter.";
            } else {
                $error = "Failed to submit report. Please try again.";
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
    <title>Report Incident - San Dionisio Connect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include "../includes/header.php"; ?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto; border-top: 5px solid #f39c12;">
        <h2 style="color: #f39c12; margin-bottom: 10px;">Report an Incident</h2>
        <p style="color: #555; margin-bottom: 20px;">Use this form to document non-emergency community issues, disputes, or general incidents.</p>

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
            <label style="font-weight: bold; display: block; margin-top: 10px;">Reported By *</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION["name"] ?? ''); ?>" required>

            <label style="font-weight: bold; display: block; margin-top: 10px;">Type of Incident *</label>
            <select name="incident_type" required style="width: 100%; padding: 15px; margin: 10px 0; border: 2px solid #ddd; border-radius: 8px; font-family: inherit;">
                <option value="Noise Complaint">Noise Complaint</option>
                <option value="Minor Accident">Minor Accident</option>
                <option value="Public Disturbance">Public Disturbance</option>
                <option value="Vandalism/Property Damage">Vandalism / Property Damage</option>
                <option value="Neighborhood Dispute">Neighborhood Dispute</option>
                <option value="Other">Other</option>
            </select>

            <label style="font-weight: bold; display: block; margin-top: 10px;">Incident Details & Location *</label>
            <textarea name="description" rows="5" placeholder="Please provide specific details about what happened, when it occurred, and the location..." required></textarea>

            <button type="submit" class="btn-submit" style="margin-top: 20px; width: 100%; background: #f39c12; font-size: 16px;">
                Submit Incident Report
            </button>
        </form>
        
        <p style="margin-top: 20px; text-align: center;">
            <a href="dashboard.php" style="text-decoration: none; color: #2c5985; font-weight: bold;">&larr; Back to Dashboard</a>
        </p>
    </div>
</div>

</body>
</html>
