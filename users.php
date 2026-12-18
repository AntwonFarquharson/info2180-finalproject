<?php

require "config.php";

checkAdmin();

$stmt = $conn->query("SELECT * FROM users");

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-heading">

    <h1>Users</h1>

    <a href="add_user.php" class="button">
        + Add User
    </a>

</div>

<div class="panel">

    <table>

        <thead>

            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($users as $user) { ?>

                <tr>

                    <td>
                        <strong>
                            <?= clean($user["firstname"]) ?>
                            <?= clean($user["lastname"]) ?>
                        </strong>
                    </td>

                    <td>
                        <?= clean($user["email"]) ?>
                    </td>

                    <td>
                        <?= clean($user["role"]) ?>
                    </td>

                    <td>
                        <?= clean($user["created_at"]) ?>
                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>