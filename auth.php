<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start(); // Buffer output to prevent header issues
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Debug: Confirm POST received
    // echo "POST received! Action: " . ($_POST['action'] ?? 'none') . "<br>"; // Remove after testing
    $action = $_POST['action'] ?? '';

    if ($action == 'register') {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Validation
        if (empty($username) || empty($email) || empty($password) || strlen($password) < 6) {
            $_SESSION['error'] = 'All fields required. Password must be at least 6 characters.';
            header('Location: index.php');
            exit;
        }

        // Check if exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = 'Username or email already exists.';
            header('Location: index.php');
            exit;
        }

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insert
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $email, $hashed])) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            header('Location: index.php');
        } else {
            $_SESSION['error'] = 'Registration failed.';
            header('Location: index.php');
        }
    } elseif ($action == 'login') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        // Debug: Confirm login attempt
        // echo "Attempting login for username: $username<br>"; // Remove after testing

        if (empty($username) || empty($password)) {
            // echo "Empty username or password<br>"; // Remove after testing
            $_SESSION['error'] = 'Username and password required.';
            header('Location: index.php');
            exit;
        }

        // Fetch user
        $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        // Debug: Check if user found
        // echo "Query executed. User found: " . ($user ? 'Yes' : 'No') . "<br>"; // Remove after testing

        if ($user && password_verify($password, $user['password'])) {
            // echo "Password verified. Redirecting...<br>"; // Remove after testing
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];
            $_SESSION['success'] = 'Login successful!';
            header('Location: dashboard.php');
            exit;
        } else {
            // echo "Invalid credentials<br>"; // Remove after testing
            $_SESSION['error'] = 'Invalid credentials.';
            header('Location: index.php');
            exit;
        }
    } elseif ($action == 'logout') {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
ob_end_flush(); // Flush output buffer
?>