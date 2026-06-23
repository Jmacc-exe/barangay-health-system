<?php
session_start();
require_once "config/database.php";

// If not logged in, kick them to login page
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$error = "";
$success = "";

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars(trim($_POST["first_name"]));
    $last_name = htmlspecialchars(trim($_POST["last_name"]));
    $contact_number = htmlspecialchars(trim($_POST["contact_number"]));
    $address = htmlspecialchars(trim($_POST["address"]));
    $current_pfp = $_POST["current_pfp"];
    
    $pfp_path = $current_pfp; // Default to existing pic

    // Handle Profile Picture Upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "assets/img/uploads/";
        $file_extension = strtolower(pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_extension, $allowed_types)) {
            // Give the file a unique name to prevent overwriting
            $new_filename = "user_" . $user_id . "_" . time() . "." . $file_extension;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $pfp_path = $target_file;
            } else {
                $error = "Sorry, there was an error uploading your file. Ensure the uploads folder exists.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    // Update Database if no errors
    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE users SET first_name=?, last_name=?, contact_number=?, address=?, profile_pic=? WHERE id=?");
        if ($stmt->execute([$first_name, $last_name, $contact_number, $address, $pfp_path, $user_id])) {
            $success = "Profile updated successfully!";
            $_SESSION["name"] = $first_name . " " . $last_name; // Update name in header
        } else {
            $error = "Database update failed.";
        }
    }
}

// Fetch Current User Data to pre-fill the form
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Determine Dashboard Link based on role
$dashboard_link = ($user["role"] === 'admin') ? "admin/dashboard.php" : "user/dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Barangay Health System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .profile-header { text-align: center; margin-bottom: 20px; }
        .pfp-preview {
            width: 120px; height: 120px;
            border-radius: 50%; /* Makes it a circle */
            object-fit: cover;
            border: 4px solid #2c5985;
            margin-bottom: 10px;
        }
        .file-input-wrapper { margin-bottom: 15px; text-align: center; }
        .btn-logout {
            background: #c0392b; color: white; padding: 10px 20px;
            text-decoration: none; border-radius: 6px; font-weight: bold;
            display: inline-block; margin-top: 15px;
        }
        .btn-logout:hover { background: #a93226; }
    </style>
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        
        <div class="profile-header">
            <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile Picture" class="pfp-preview" onerror="this.src='assets/img/default.png'">
            <h2><?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?></h2>
            <p style="color: #777; text-transform: uppercase; font-size: 14px; font-weight: bold;"><?php echo htmlspecialchars($user['role']); ?></p>
        </div>

        <?php if ($error): ?><div class="alert error" style="color: red; text-align:center; margin-bottom:10px;"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert success" style="color: green; text-align:center; margin-bottom:10px;"><?php echo $success; ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="current_pfp" value="<?php echo htmlspecialchars($user['profile_pic']); ?>">
            
            <div class="file-input-wrapper">
                <label style="font-weight: bold; display: block; margin-bottom: 5px;">Change Profile Picture:</label>
                <input type="file" name="profile_pic" accept="image/*" style="border: none; padding: 0;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label>First Name</label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                </div>
                <div>
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                </div>
            </div>

            <label>Contact Number</label>
            <input type="tel" name="contact_number" value="<?php echo htmlspecialchars($user['contact_number']); ?>">

            <label>Address</label>
            <textarea name="address" rows="2" required><?php echo htmlspecialchars($user['address']); ?></textarea>

            <button type="submit" class="btn-submit" style="margin-top: 15px;">Save Changes</button>
        </form>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
            <a href="<?php echo $dashboard_link; ?>" style="text-decoration: none; color: #2c5985; font-weight: bold;">&larr; Back to Dashboard</a>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </div>
</div>

</body>
</html>