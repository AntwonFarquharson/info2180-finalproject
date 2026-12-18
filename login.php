<?php

require "config.php";

checkPost();

$email = trim($_POST["email"]);
$password = $_POST["password"];

// Validate the email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showError("Please enter a valid email.");
}

// Find the user
$sql = "SELECT * FROM users WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Check the password
if ($user && password_verify($password, $user["password"])) {

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["firstname"] = $user["firstname"];
    $_SESSION["lastname"] = $user["lastname"];
    $_SESSION["role"] = $user["role"];

    echo $user["role"];

} else {

    showError("Incorrect email or password.");

}