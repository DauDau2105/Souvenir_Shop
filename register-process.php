<?php
session_start();
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    // Validate
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $_SESSION['register_error'] = 'Please fill in all required fields.';
        $_SESSION['old_name'] = $name;
        $_SESSION['old_email'] = $email;
        $_SESSION['old_phone'] = $phone;
        header("Location: authentication-register.php");
        exit;
    }

    try {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        if ($stmt->fetch()) {
            $_SESSION['register_error'] = 'Email is already in use.';
            $_SESSION['old_name'] = $name;
            $_SESSION['old_email'] = $email;
            $_SESSION['old_phone'] = $phone;
            header("Location: authentication-register.php");
            exit;
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (:name, :email, :phone, :password)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();
        
        $_SESSION['register_success'] = true;
        header("Location: authentication-register.php");
        exit;
        
    } catch(PDOException $e) {
        $_SESSION['register_error'] = 'Error: ' . $e->getMessage();
        $_SESSION['old_name'] = $name;
        $_SESSION['old_email'] = $email;
        $_SESSION['old_phone'] = $phone;
        header("Location: authentication-register.php");
        exit;
    }
} else {
    header("Location: authentication-register.php");
    exit;
}
?>
