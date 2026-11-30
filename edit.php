<?php
require_once 'common.php';
requireLogin();

require_once 'db.php';

$matric = $_GET['matric'] ?? $_POST['matric'] ?? '';

$stmt = $conn->prepare(
    "SELECT matric, name, role
     FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$user) {
    exit("User not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $name = trim($_POST['name'] ?? '');
    $role = $_POST['role'] ?? '';

    if (
        $name === '' ||
        strlen($name) > 100 ||
        !in_array($role, ['student', 'lecturer'], true)
    ) {
        $message = "Please enter valid information.";
    } else {

        $update = $conn->prepare(
            "UPDATE users
             SET name = ?, role = ?
             WHERE matric = ?"
        );

        $update->bind_param(
            "sss",
            $name,
            $role,
            $matric
        );

        if ($update->execute()) {

            if ($_SESSION['matric'] === $matric) {
                $_SESSION['name'] = $name;
                $_SESSION['role'] = $role;
            }

            header("Location: users.php?updated=1");
            exit();

        } else {
            $message = "Update failed.";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Update User</h2>

    <?php if ($message !== ""): ?>
        <p class="error">
            <?= escape($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="edit.php">

        <input type="hidden" name="csrf_token"
               value="<?= escape(csrfToken()) ?>">

        <label>Matric</label>
        <input type="text" name="matric"
               value="<?= escape($user['matric']) ?>"
               readonly>

        <label>Name</label>
        <input type="text" name="name"
               value="<?= escape($user['name']) ?>"
               maxlength="100" required>

        <label>Access Level</label>

        <select name="role" required>

            <option value="student"
                <?= $user['role'] === 'student'
                    ? 'selected' : '' ?>>
                Student
            </option>

            <option value="lecturer"
                <?= $user['role'] === 'lecturer'
                    ? 'selected' : '' ?>>
                Lecturer
            </option>

        </select>

        <button type="submit">Update</button>

        <a href="users.php" class="cancel">
            Cancel
        </a>

    </form>

</div>

</body>
</html>