<?php
require_once 'common.php';
requireLogin();

require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: users.php");
    exit();
}

verifyCsrf();

$matric = $_POST['matric'] ?? '';

$stmt = $conn->prepare(
    "DELETE FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);

if ($stmt->execute()) {

    if ($_SESSION['matric'] === $matric) {

        session_unset();
        session_destroy();

        header("Location: login.php");
        exit();
    }

    header("Location: users.php?deleted=1");
    exit();

} else {

    exit("Delete failed.");

}