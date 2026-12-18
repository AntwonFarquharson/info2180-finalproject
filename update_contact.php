<?php

require "config.php";

checkLogin();
checkPost();

$id = (int) $_POST["id"];
$action = $_POST["action"];

// Find the contact
$stmt = $conn->prepare(
    "SELECT * FROM contacts WHERE id = ?"
);

$stmt->execute([$id]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    showError("Contact not found.");
}

// Assign the contact to the logged-in user
if ($action == "assign") {

    $sql = "UPDATE contacts
            SET assigned_to = ?, updated_at = NOW()
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $_SESSION["user_id"],
        $id
    ]);

    echo "Contact assigned successfully.";

}

// Switch the contact type
elseif ($action == "switch") {

    if ($contact["type"] == "Sales Lead") {

        $newType = "Support";

    } else {

        $newType = "Sales Lead";

    }

    $sql = "UPDATE contacts
            SET type = ?, updated_at = NOW()
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $newType,
        $id
    ]);

    echo "Contact type updated successfully.";

} else {

    showError("Invalid action.");

}