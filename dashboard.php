
<?php

require "config.php";

checkLogin();

$filter = "all";

if (isset($_GET["filter"])) {
    $filter = $_GET["filter"];
}

// Get contacts based on the selected filter
if ($filter == "sales") {

    $stmt = $conn->prepare(
        "SELECT * FROM contacts WHERE type = ?"
    );

    $stmt->execute(["Sales Lead"]);

} elseif ($filter == "support") {

    $stmt = $conn->prepare(
        "SELECT * FROM contacts WHERE type = ?"
    );

    $stmt->execute(["Support"]);

} elseif ($filter == "assigned") {

    $stmt = $conn->prepare(
        "SELECT * FROM contacts WHERE assigned_to = ?"
    );

    $stmt->execute([$_SESSION["user_id"]]);

} else {

    $stmt = $conn->query("SELECT * FROM contacts");

}

$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="page-heading">

    <h1>Dashboard</h1>

    <a href="add_contact.php" class="button">
        + Add Contact
    </a>

</div>

<div class="panel">

    <div class="filters">

        <strong>Filter By:</strong>

        <a href="dashboard.php?filter=all"
           class="<?= $filter == 'all' ? 'active' : '' ?>">
            All
        </a>

        <a href="dashboard.php?filter=sales"
           class="<?= $filter == 'sales' ? 'active' : '' ?>">
            Sales Leads
        </a>

        <a href="dashboard.php?filter=support"
           class="<?= $filter == 'support' ? 'active' : '' ?>">
            Support
        </a>

        <a href="dashboard.php?filter=assigned"
           class="<?= $filter == 'assigned' ? 'active' : '' ?>">
            Assigned to me
        </a>

    </div>

    <table>

        <thead>

            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company</th>
                <th>Type</th>
                <th></th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($contacts as $contact) { ?>

                <tr>

                    <td>
                        <a href="contact_details.php?id=<?= $contact["id"] ?>"
                           style="color: inherit; text-decoration: none;">
                            <strong>
                                <?= clean($contact["title"]) ?>
                                <?= clean($contact["firstname"]) ?>
                                <?= clean($contact["lastname"]) ?>
                            </strong>
                        </a>
                    </td>

                    <td>
                        <?= clean($contact["email"]) ?>
                    </td>

                    <td>
                        <?= clean($contact["company"]) ?>
                    </td>

                    <td>

                        <?php if ($contact["type"] == "Sales Lead") { ?>

                            <span class="sales">
                                SALES LEAD
                            </span>

                        <?php } else { ?>

                            <span class="support">
                                SUPPORT
                            </span>

                        <?php } ?>

                    </td>

                    <td>
                        <a href="contact_details.php?id=<?= $contact["id"] ?>">
                            View
                        </a>
                    </td>

                </tr>

            <?php } ?>

            <?php if (count($contacts) == 0) { ?>

                <tr>
                    <td colspan="5">No contacts found.</td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>
