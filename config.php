<?php

session_start();

$host = "localhost";
$username = "root";
$password = "";
$dbname = "dolphin_crm";

// Connect to MySQL
$conn = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$conn->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

// Escape text before displaying it
function clean($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

// Check if the user is logged in
function checkLogin() {
    if (!isset($_SESSION["user_id"])) {
        http_response_code(401);
        exit("Please log in.");
    }
}

// Check if the user is an administrator
function checkAdmin() {
    checkLogin();

    if ($_SESSION["role"] != "Admin") {
        http_response_code(403);
        exit("Access denied.");
    }
}

// Display an error message
function showError($message) {
    http_response_code(400);
    exit($message);
}

// Check that a request came from our website
function checkPost() {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        showError("Invalid request.");
    }

    if (!isset($_POST["token"]) ||
        $_POST["token"] != $_SESSION["token"]) {
        showError("Invalid security token.");
    }
}

if (!isset($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}