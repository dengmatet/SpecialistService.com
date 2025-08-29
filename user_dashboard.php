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
    <title>User Dashboard</title>
    <link rel="stylesheet" href="static/css/reset.css">
    <link rel="stylesheet" href="static/css/style.css" />
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="static/js/script.js" defer></script>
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
    <h1>Welcome to the User Dashboard </h1>
    <p>Manage your application settings and user accounts from this dashboard user panel.</p>
    <button onclick="window.location.href='logout.php'">Logout</button>
  </div>
</body>
</html>