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
    <title>Admin Dashboard</title>
    <!--link rel="stylesheet" href="static/css/reset.css"-->
    <link rel="stylesheet" href="static/css/style.css" />
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>
    <header class="nav-bar">
          <div class="header-brand">
              <img src="#" alt="Logo">
              <h3>Logo</h3>
          </div>
         
          <nav>
              <ul class="nav-links">
                  <li><a href="admin_dashboard.php">Dashboard</a></li>
                  <li><a href="manage_users.php">Services</a></li>
                  <li><a href="about_specialists.php">About</a></li>
                  <div class="user_settings">
                      <a href="#"><ion-icon name="person-circle-outline"></ion-icon></a><h3><?= $_SESSION['username'] ?></h3>
                  </div>
              </ul>
          </nav>
           <div class="menu-icon">
              <ion-icon name="menu-outline"></ion-icon>
          </div>
    </header>
  <!--section>
    <div class="showcase">
      <h2>Admin Showcase</h2>
      <p>Here you can find the latest updates and important information.</p>
    </div>
  </section>

  <section>
    <div class="box">
        <h1>Welcome to the Admin Dashboard </h1>
        <p>Manage your application settings and user accounts from this dashboard admin panel.</p>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
  </section-->
  <script src="static/js/script.js"></script>
</body>
</html>