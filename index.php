<?php
require "config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dolphin CRM</title>

    <link rel="stylesheet" href="styles.css">
    <script src="app.js" defer></script>
</head>

<body>

    <header>
        <h3>🐬 Dolphin CRM</h3>
    </header>

    <input type="hidden" id="token"
           value="<?= clean($_SESSION["token"]) ?>">

    <?php if (!isset($_SESSION["user_id"])) { ?>

        <div id="login-section">

            <form id="login-form">

                <h1>Login</h1>

                <input type="email"
                       name="email"
                       placeholder="Email address"
                       required>

                <input type="password"
                       name="password"
                       placeholder="Password"
                       required>

                <button type="submit">
                    Login
                </button>

                <p id="login-message"></p>

            </form>

            <footer>
                Copyright &copy; 2026 Dolphin CRM
            </footer>

        </div>

    <?php } ?>

    <div id="website"
         <?php if (!isset($_SESSION["user_id"])) {
             echo 'style="display:none;"';
         } ?>>

        <aside>

            <nav>

                <a href="dashboard.php">
                    Home
                </a>

                <a href="add_contact.php">
                    New Contact
                </a>

                <a href="users.php"
                   id="users-link"
                   <?php if (!isset($_SESSION["role"]) ||
                       $_SESSION["role"] != "Admin") {
                       echo 'style="display:none;"';
                   } ?>>
                    Users
                </a>

                <hr>

                <a href="logout.php" id="logout-link">
                    Logout
                </a>

            </nav>

        </aside>

        <main id="content">

            <!-- AJAX loads pages here -->

        </main>

    </div>

</body>

</html>