<?php 
session_start(); 
require_once "config/database.php"; 

$error = "";

// Ensure sanitize function exists
if (!function_exists('sanitize')) {
    function sanitize($data) { return htmlspecialchars(trim($data)); }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["first_name"] . " " . $user["last_name"];
            $_SESSION["role"] = $user["role"];

            // Log activity if the function exists
            if (function_exists('logActivity')) {
                logActivity($user["id"], "User logged in", "Authentication");
            }

            header($user["role"] === 'admin' ? "Location: admin/dashboard.php" : "Location: user/dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Barangay Health System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="container">
    <div class="card">
        <h2>Login</h2>

        <?php if ($error): ?>
            <div class="alert error" style="color: red; margin-bottom: 10px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email Address</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-submit" style="margin-top: 20px;">LOGIN</button>
        </form>


    </div>
</div>

</body>
</html>