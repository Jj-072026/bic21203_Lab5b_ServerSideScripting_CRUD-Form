<?php
require_once 'db.php';
require_once 'common.php';

if (isset($_SESSION['matric'])) {
    header("Location: users.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $matric = trim($_POST['matric'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT matric, name, password, role
         FROM users
         WHERE matric = ?"
    );

    $stmt->bind_param("s", $matric);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (
        $user &&
        password_verify(
            $password,
            $user['password']
        )
    ) {

        session_regenerate_id(true);

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: users.php");
        exit();

    } else {

        $message = "Invalid username or password.";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>User Login</h2>

    <?php if (isset($_GET['registered'])): ?>
        <p class="success">
            Registration successful.
            Please login.
        </p>
    <?php endif; ?>

    <?php if ($message !== ""): ?>
        <p class="error">
            <?= escape($message) ?>
            Try <a href="login.php">login</a> again.
        </p>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <input type="hidden" name="csrf_token"
               value="<?= escape(csrfToken()) ?>">

        <label>Matric</label>
        <input type="text" name="matric"
               maxlength="10" required>

        <label>Password</label>
        <input type="password" name="password"
               required>

        <button type="submit">Login</button>

    </form>

    <p>
        <a href="register.php">Register</a>
        here if you have not.
    </p>

</div>

</body>
</html>