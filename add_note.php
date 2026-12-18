<?php

require "config.php";

checkLogin();
checkPost();

$contact_id = (int) $_POST["contact_id"];
$comment = trim($_POST["comment"]);
$created_by = $_SESSION["user_id"];

// Check that the note is not empty
if ($comment == "") {
    showError("Please enter a note.");
}

// Check that the contact exists
$stmt = $conn->prepare(
    "SELECT id FROM contacts WHERE id = ?"
);

$stmt->execute([$contact_id]);

if (!$stmt->fetch()) {
    showError("Contact not found.");
}

// Save the note
$sql = "INSERT INTO notes
        (contact_id, comment, created_by, created_at)
        VALUES (?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);

$stmt->execute([
    $contact_id,
    $comment,
    $created_by
]);

// Update the contact's modified date
$sql = "UPDATE contacts
        SET updated_at = NOW()
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->execute([$contact_id]);

echo "Note added successfully.";