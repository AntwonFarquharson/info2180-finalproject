<?php

require "config.php";

checkAdmin();

// Save a new user
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    checkPost();

    $firstname = trim($_POST["firstname"]);
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    // Check for empty fields
    if ($firstname == "" || $lastname == "") {
        showError("Please enter your first and last name.");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        showError("Invalid email address.");
    }

    // Validate password
    if (!preg_match("/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/", $password)) {

        showError(
            "Password must have at least 8 characters, 
             one capital letter and one number."
        );

    }

    // Validate role
    if ($role != "Admin" && $role != "Member") {
        showError("Invalid role.");
    }

    // Check if the email already exists
    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        showError("This email is already registered.");
    }

    // Hash the password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert the new user
    $sql = "INSERT INTO users
            (firstname, lastname, email, password, role, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $firstname,
        $lastname,
        $email,
        $hashedPassword,
        $role
    ]);

    echo "User added successfully.";

    exit;
}

?>

<h1>New User</h1>

<div class="panel">

    <form id="add-user-form"
          action="add_user.php"
          method="post">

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
                <label>Password</label>

                <input type="password"
                       name="password"
                       required>
            </div>

            <div>
                <label>Role</label>

                <select name="role">
                    <option value="Member">Member</option>
                    <option value="Admin">Admin</option>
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