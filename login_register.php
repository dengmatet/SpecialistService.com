<?php

// Start session
session_start();
require_once 'config.php';

// Handle registration
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Insert new user into database
    $checkEmail = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email already exists.';
        $_SESSION['active_form'] = 'register';
    }else{
        $conn->query("INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')");
    }
    header('Location: index.php');
    exit();
}

// Handle login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check user credentials
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            if ($user['role'] === 'admin') {

                // Redirect to admin dashboard
                header('Location: admin_dashboard.php');
                exit();
            } elseif ($user['role'] === 'manager') {

                // Redirect to manager dashboard
                header('Location: manager_dashboard.php');
                exit();
            } else {

                // Redirect to user dashboard
                header('Location: user_dashboard.php');
                exit();
            }
        }
    }
    $_SESSION['login_error'] = 'Invalid email or password.';
    $_SESSION['active_form'] = 'login';
    header('Location: index.php');
    exit();
}
?>