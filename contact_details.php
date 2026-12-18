<?php

require "config.php";

checkLogin();

$id = (int) $_GET["id"];

// Get the contact and the names of the users
$sql = "SELECT contacts.*,
        creator.firstname AS creator_firstname,
        creator.lastname AS creator_lastname,
        assigned.firstname AS assigned_firstname,
        assigned.lastname AS assigned_lastname
        FROM contacts
        LEFT JOIN users AS creator
        ON contacts.created_by = creator.id
        LEFT JOIN users AS assigned
        ON contacts.assigned_to = assigned.id
        WHERE contacts.id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    showError("Contact not found.");
}

// Get notes for this contact
$sql = "SELECT notes.*,
        users.firstname,
        users.lastname
        FROM notes
        JOIN users ON notes.created_by = users.id
        WHERE notes.contact_id = ?
        ORDER BY notes.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Determine the opposite contact type
if ($contact["type"] == "Sales Lead") {

    $newType = "Support";

} else {

    $newType = "Sales Lead";

}

?>

<div class="page-heading">

    <div>

        <h1>
            <?= clean($contact["title"]) ?>
            <?= clean($contact["firstname"]) ?>
            <?= clean($contact["lastname"]) ?>
        </h1>

        <p class="small-text">

            Created on <?= clean($contact["created_at"]) ?>

            by <?= clean($contact["creator_firstname"] ?? "") ?>
            <?= clean($contact["creator_lastname"] ?? "") ?>

        </p>

        <p class="small-text">
            Updated on <?= clean($contact["updated_at"]) ?>
        </p>

    </div>

    <div class="contact-buttons">

        <form class="update-form"
              action="update_contact.php"
              method="post">

            <input type="hidden"
                   name="id"
                   value="<?= $id ?>">

            <input type="hidden"
                   name="action"
                   value="assign">

            <button class="green-button" type="submit">
                Assign to me
            </button>

        </form>

        <form class="update-form"
              action="update_contact.php"
              method="post">

            <input type="hidden"
                   name="id"
                   value="<?= $id ?>">

            <input type="hidden"
                   name="action"
                   value="switch">

            <button class="yellow-button" type="submit">

                Switch to <?= clean($newType) ?>

            </button>

        </form>

    </div>

</div>

<div class="panel">

    <div class="form-grid">

        <div>
            <label>Email</label>

            <p><?= clean($contact["email"]) ?></p>
        </div>

        <div>
            <label>Telephone</label>

            <p><?= clean($contact["telephone"]) ?></p>
        </div>

        <div>
            <label>Company</label>

            <p><?= clean($contact["company"]) ?></p>
        </div>

        <div>
            <label>Assigned To</label>

            <p>
                <?= clean($contact["assigned_firstname"] ?? "") ?>
                <?= clean($contact["assigned_lastname"] ?? "") ?>
            </p>
        </div>

        <div>
            <label>Type</label>

            <p><?= clean($contact["type"]) ?></p>
        </div>

    </div>

</div>

<div class="panel notes-panel">

    <h2>Notes</h2>

    <?php foreach ($notes as $note) { ?>

        <div class="note">

            <strong>

                <?= clean($note["firstname"]) ?>
                <?= clean($note["lastname"]) ?>

            </strong>

            <p>
                <?= nl2br(clean($note["comment"])) ?>
            </p>

            <p class="small-text">
                <?= clean($note["created_at"]) ?>
            </p>

        </div>

    <?php } ?>

    <?php if (count($notes) == 0) { ?>

        <p>No notes have been added.</p>

    <?php } ?>

    <form id="add-note-form"
          action="add_note.php"
          method="post">

        <input type="hidden"
               name="contact_id"
               value="<?= $id ?>">

        <label>

            Add a note about
            <?= clean($contact["firstname"]) ?>

        </label>

        <textarea name="comment"
                  placeholder="Enter details here"
                  rows="5"
                  required></textarea>

        <p class="message"></p>

        <div class="form-bottom">

            <button type="submit">
                Add Note
            </button>

        </div>

    </form>

</div>