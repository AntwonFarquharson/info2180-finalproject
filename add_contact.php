<?php

require "config.php";

checkLogin();

// Save a new contact
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    checkPost();

    $title = $_POST["title"];
    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $telephone = trim($_POST["telephone"]);
    $company = trim($_POST["company"]);
    $type = $_POST["type"];
    $assigned_to = (int) $_POST["assigned_to"];
    $created_by = $_SESSION["user_id"];

    // Validate fields
    if ($firstname == "" || $lastname == "" ||
        $telephone == "" || $company == "") {

        showError("Please complete all fields.");

    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        showError("Invalid email address.");
    }

    $titles = ["Mr.", "Mrs.", "Ms.", "Dr.", "Prof."];

    if (!in_array($title, $titles)) {
        showError("Invalid title.");
    }

    if (!preg_match("/^[0-9+() -]{7,30}$/", $telephone)) {
        showError("Invalid telephone number.");
    }

    if ($type != "Sales Lead" && $type != "Support") {
        showError("Invalid contact type.");
    }

    // Check that the assigned user exists
    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE id = ?"
    );

    $stmt->execute([$assigned_to]);

    if (!$stmt->fetch()) {
        showError("Invalid assigned user.");
    }

    // Insert contact into the database
    $sql = "INSERT INTO contacts
            (title, firstname, lastname, email,
             telephone, company, type, assigned_to,
             created_by, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $title,
        $firstname,
        $lastname,
        $email,
        $telephone,
        $company,
        $type,
        $assigned_to,
        $created_by
    ]);

    echo "Contact added successfully.";

    exit;
}

// Get all users for the Assigned To field
$stmt = $conn->query(
    "SELECT id, firstname, lastname FROM users"
);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h1>New Contact</h1>

<div class="panel">

    <form id="add-contact-form"
          action="add_contact.php"
          method="post">

        <div class="title-field">

            <label>Title</label>

            <select name="title">
                <option>Mr.</option>
                <option>Mrs.</option>
                <option>Ms.</option>
                <option>Dr.</option>
                <option>Prof.</option>
            </select>

        </div>

        <div class="form-grid">

            <div>
                <label>First Name</label>

                <input type="text"
                       name="firstname"
                       placeholder="Jane"
                       maxlength="50"
                       required>
            </div>

            <div>
                <label>Last Name</label>

                <input type="text"
                       name="lastname"
                       placeholder="Doe"
                       maxlength="50"
                       required>
            </div>

            <div>
                <label>Email</label>

                <input type="email"
                       name="email"
                       placeholder="someone@example.com"
                       maxlength="100"
                       required>
            </div>

            <div>
                <label>Telephone</label>

                <input type="tel"
                       name="telephone"
                       placeholder="876-123-4567"
                       maxlength="30"
                       required>
            </div>

            <div>
                <label>Company</label>

                <input type="text"
                       name="company"
                       maxlength="100"
                       required>
            </div>

            <div>
                <label>Type</label>

                <select name="type">
                    <option>Sales Lead</option>
                    <option>Support</option>
                </select>
            </div>

            <div>
                <label>Assigned To</label>

                <select name="assigned_to" required>

                    <?php foreach ($users as $user) { ?>

                        <option value="<?= $user["id"] ?>">

                            <?= clean($user["firstname"]) ?>
                            <?= clean($user["lastname"]) ?>

                        </option>

                    <?php } ?>

                </select>
            </div>

        </div>

        <p class="message"></p>

        <div class="form-bottom">

            <button type="submit">
                Save
            </button>

        </div>

    </form>

</div>