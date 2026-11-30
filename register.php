<?php
require_once 'db.php';
require_once 'common.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $matric = trim($_POST['matric'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (
        $matric === '' ||
        $name === '' ||
        $password === '' ||
        strlen($matric) > 10 ||
        strlen($name) > 100 ||
        strlen($password) > 72 ||
        !in_array($role, ['student', 'lecturer'], true)
    ) {
        $message = "Please enter valid information.";
    } else {

        $check = $conn->prepare(
            "SELECT matric FROM users WHERE matric = ?"
        );

        $check->bind_param("s", $matric);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "Matric number already exists.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users
                (matric, name, password, role)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $matric,
                $name,
                $hashedPassword,
                $role
            );

            if ($stmt->execute()) {
                header(
                    "Location: login.php?registered=1"
                );
                exit();
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>User Registration</h2>

    <?php if ($message !== ""): ?>
        <p class="error">
            <?= escape($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <input type="hidden" name="csrf_token"
               value="<?= escape(csrfToken()) ?>">

        <label>Matric</label>
        <input type="text" name="matric"
               maxlength="10" required>

        <label>Name</label>
        <input type="text" name="name"
               maxlength="100" required>

        <label>Password</label>
        <input type="password" name="password"
               maxlength="72" required>

        <label>Role</label>
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>

        <button type="submit">Submit</button>

    </form>

    <p>
        Already registered?
        <a href="login.php">Login here</a>.
    </p>

</div>

</body>
</html>