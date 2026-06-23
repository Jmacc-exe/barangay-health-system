<?php
session_start();
require_once "config/database.php";

$error = "";
$success = "";

// Ensure sanitize function exists
if (!function_exists('sanitize')) {
    function sanitize($data) { return htmlspecialchars(trim($data)); }
}

if (!empty($_POST)) {
    $first_name = sanitize($_POST["first_name"]);
    $last_name = sanitize($_POST["last_name"]);
    $email = sanitize($_POST["email"]);
    $contact_number = sanitize($_POST["contact_number"] ?? "");
    $address = sanitize($_POST["address"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($first_name) || empty($last_name) || empty($email) || empty($address) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, contact_number, address, password, role) VALUES (?, ?, ?, ?, ?, ?, 'resident')");

            if ($stmt->execute([$first_name, $last_name, $email, $contact_number, $address, $hashed_password])) {
                $success = "Registration successful. You may now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Barangay Health System</title>
    <link rel="stylesheet" href="assets/css/style.css"> </head>
<body>

<?php include "includes/header.php"; ?> <div class="container">
    <div class="card">
        <h2>Create Account</h2>

        <?php if ($error): ?><div class="alert error"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert success"><?php echo $success; ?></div><?php endif; ?>

        <form method="POST">
            <label>First Name *</label>
            <input type="text" name="first_name" required>

            <label>Last Name *</label>
            <input type="text" name="last_name" required>

            <label>Email Address *</label>
            <input type="email" name="email" required>

            <label>Contact Number</label>
            <input type="tel" name="contact_number">

            <label>Address *</label>
            <textarea name="address" rows="2" required></textarea>

            <label>Password *</label>
            <input type="password" name="password" required>

            <label>Confirm Password *</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" class="btn-submit">Register</button>
        </form>

    </div>
</div>

</body>
</html>