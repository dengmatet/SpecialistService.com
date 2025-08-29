<?php

// Admin Dashboard
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="static/css/reset.css">
    <link rel="stylesheet" href="static/css/style.css" />
</head>
<body>
    <header>
    <a class="header-brand" href="admin_dashboard.php">LOGO</a>
    <nav>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="manage_users.php">Services</a></li>
            <li><a href="about_specialists.php">About Us</a></li>
            <li><a href="" class="user_settings"><?= $_SESSION['username'] ?></a></li>
        </ul>
    </nav>
     <div class="icon">
        <ion-icon name="menu-outline"></ion-icon>
    </div>
  </header>

    <div class="box">
    <h1>Welcome to the Manager Dashboard </h1>
    <p>Manage your application settings and user accounts from this dashboard manager panel.</p>
    <button onclick="window.location.href='logout.php'">Logout</button>
  </div>
</body>
</html>