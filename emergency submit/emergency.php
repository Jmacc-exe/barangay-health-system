<?php include "../includes/header.php"; ?>
<link rel="stylesheet" href="../assets/css/style.css">
<div class="container">
    <div class="card">
        <h2 style="margin-bottom: 20px; color: #2c3e50;">EMERGENCY ASSISTANCE REQUEST</h2>
        <form action="process_emergency.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <textarea name="desc" placeholder="Describe the emergency..." required></textarea>
            <button type="submit" class="btn-submit">SUBMIT REQUEST</button>
        </form>
    </div>
</div>