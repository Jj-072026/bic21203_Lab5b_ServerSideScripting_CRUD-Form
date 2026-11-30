<?php
require_once 'common.php';
requireLogin();

require_once 'db.php';

$result = $conn->query(
    "SELECT matric, name, role
     FROM users
     ORDER BY matric ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container wide">

    <h2>User Management</h2>

    <p>
        Welcome,
        <strong>
            <?= escape($_SESSION['name']) ?>
        </strong>
    </p>

    <p>
        Role: <?= escape($_SESSION['role']) ?>
    </p>

    <form method="POST" action="logout.php">
        <input type="hidden" name="csrf_token"
               value="<?= escape(csrfToken()) ?>">
        <button type="submit" class="logout">
            Logout
        </button>
    </form>

    <?php if (isset($_GET['updated'])): ?>
        <p class="success">
            User updated successfully.
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">
            User deleted successfully.
        </p>
    <?php endif; ?>

    <table>

        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($row = $result->fetch_assoc()): ?>

            <tr>

                <td><?= escape($row['matric']) ?></td>
                <td><?= escape($row['name']) ?></td>
                <td><?= escape($row['role']) ?></td>

                <td class="actions">

                    <a class="update-btn"
                       href="edit.php?matric=<?= urlencode($row['matric']) ?>">
                        Update
                    </a>

                    <form method="POST"
                          action="delete.php"
                          class="inline-form"
                          onsubmit="return confirm('Delete this user?');">

                        <input type="hidden"
                               name="matric"
                               value="<?= escape($row['matric']) ?>">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape(csrfToken()) ?>">

                        <button type="submit"
                                class="delete-btn">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <p>
        <a href="register.php">Register New User</a>
    </p>

</div>

</body>
</html>