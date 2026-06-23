<?php
// Safely start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Automatically fix file paths depending on if we are in the root folder or the admin/user folders
$prefix = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../' : '';

// Fetch the user's profile picture if logged in
$nav_pfp = $prefix . "assets/img/default.png"; 
if (isset($_SESSION["user_id"]) && isset($pdo)) {
    $stmt_pfp = $pdo->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt_pfp->execute([$_SESSION["user_id"]]);
    $user_data = $stmt_pfp->fetch();
    if ($user_data && !empty($user_data['profile_pic'])) {
        // If the database has an absolute path or a path starting with 'assets', prepend the prefix
        $nav_pfp = $prefix . ltrim($user_data['profile_pic'], '/');
    }
}
?>

<style>
    /* Fixed Top Navbar Styling */
    body { 
        margin: 0; 
        padding-top: 80px; /* Adds space so content isn't hidden under the fixed navbar */
    }
    
    .top-navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 40px;
        z-index: 1000;
        box-sizing: border-box;
    }

    .nav-logo { 
        font-weight: bold; 
        font-size: 20px; 
        color: #2c5985; 
        text-decoration: none; 
        display: flex; 
        align-items: center; 
        gap: 15px; 
    }
    .nav-logo img { height: 45px; }
    
    .nav-links { display: flex; align-items: center; gap: 20px; }
    .nav-links a.nav-item { 
        text-decoration: none; 
        color: #555; 
        font-weight: bold; 
        padding: 8px 15px; 
        border-radius: 6px; 
        transition: 0.2s; 
    }
    .nav-links a.nav-item:hover { background: #f0f4f8; color: #2c5985; }

    /* Profile Dropdown Container */
    .profile-wrapper { position: relative; margin-left: 15px; }
    .nav-avatar { 
        width: 45px; 
        height: 45px; 
        border-radius: 50%; 
        object-fit: cover; 
        border: 2px solid #ddd; 
        cursor: pointer; 
        transition: 0.2s;
    }
    .nav-avatar:hover { border-color: #2c5985; }
    
    /* The Chrome-Style Dropdown Modal */
    .profile-dropdown {
        display: none; /* Hidden by default */
        position: absolute;
        right: 0;
        top: 60px;
        background: #202124; /* Dark background like the Chrome image */
        width: 280px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
    }
    .profile-dropdown.active { display: block; }
    
    .dropdown-header { 
        padding: 20px; 
        text-align: center; 
        border-bottom: 1px solid #3c4043; 
    }
    .dropdown-header img { 
        width: 70px; 
        height: 70px; 
        border-radius: 50%; 
        object-fit: cover; 
        margin-bottom: 10px; 
    }
    .dropdown-header h4 { margin: 0; color: #fff; font-size: 16px; }
    .dropdown-header p { margin: 5px 0 0 0; font-size: 13px; color: #9aa0a6; }
    
    .dropdown-links { padding: 10px 0; }
    .dropdown-links a { 
        display: block; 
        padding: 12px 20px; 
        text-decoration: none; 
        color: #e8eaed; 
        font-size: 14px;
        transition: 0.2s; 
    }
    .dropdown-links a:hover { background: #303134; }
    .dropdown-links a.logout-btn { border-top: 1px solid #3c4043; margin-top: 5px; }
</style>

<div class="top-navbar">
    <a href="dashboard.php" class="nav-logo">
    <img src="<?php echo $prefix; ?>assets/img/logo.png" alt="Logo" onerror="this.style.display='none'"> 
    San Dionisio Connect
</a>

   <div class="nav-links">
        <?php if (isset($_SESSION["role"])): ?>
            
            <?php if ($_SESSION["role"] == "admin"): ?>
                <a href="<?php echo $prefix; ?>admin/dashboard.php" class="nav-item">Home</a>
                <a href="<?php echo $prefix; ?>admin/supplies.php" class="nav-item">Supplies</a>
                <a href="<?php echo $prefix; ?>admin/incidents.php" class="nav-item">Incidents</a>
                <a href="<?php echo $prefix; ?>admin/reports.php" class="nav-item">Reports</a>
            <?php else: ?>
                <a href="<?php echo $prefix; ?>user/dashboard.php" class="nav-item">Home</a>
                <a href="<?php echo $prefix; ?>user/my_requests.php" class="nav-item">My Requests</a>
            <?php endif; ?>

            <div class="profile-wrapper">
                <img src="<?php echo htmlspecialchars($nav_pfp); ?>" alt="Avatar" class="nav-avatar" onclick="toggleDropdown()" onerror="this.onerror=null; this.src='<?php echo $prefix; ?>assets/img/default.png'">
                
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header">
                        <img src="<?php echo htmlspecialchars($nav_pfp); ?>" alt="Avatar" onerror="this.onerror=null; this.src='<?php echo $prefix; ?>assets/img/default.png'">
                        <h4><?php echo htmlspecialchars($_SESSION["name"] ?? "User"); ?></h4>
                        <p><?php echo htmlspecialchars($_SESSION["role"] ?? "Resident"); ?></p>
                    </div>
                    <div class="dropdown-links">
                        <a href="<?php echo $prefix; ?>profile.php">&#9998; Customize profile</a>
                        <a href="<?php echo $prefix; ?>logout.php" class="logout-btn">&#10162; Sign out</a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <a href="<?php echo $prefix; ?>login.php" class="nav-item">Login</a>
            <a href="<?php echo $prefix; ?>register.php" class="nav-item" style="background: #2c5985; color: white;">Register</a>
        <?php endif; ?>
    </div>
 </div>
 
<script>
    // JavaScript to make the dropdown open and close
    function toggleDropdown() {
        document.getElementById("profileDropdown").classList.toggle("active");
    }

    // Close the dropdown if the user clicks anywhere else on the screen
    window.onclick = function(event) {
        if (!event.target.matches('.nav-avatar')) {
            var dropdowns = document.getElementsByClassName("profile-dropdown");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('active')) {
                    openDropdown.classList.remove('active');
                }
            }
        }
    }
</script>