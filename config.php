<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start(); // Buffer output to prevent header issues
session_start(); // Start session for all pages

// Database configuration
$host = 'localhost';
$dbname = 'voting_system';
$username = 'root'; // Default XAMPP user
$password = ''; // Default XAMPP password (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to check if logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to get current user role
function getUserRole($pdo) {
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetchColumn();
}
?>