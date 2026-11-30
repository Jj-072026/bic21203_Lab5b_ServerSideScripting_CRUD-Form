<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['matric'])) {
        header("Location: login.php");
        exit();
    }
}

function escape($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf() {
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            csrfToken(),
            $_POST['csrf_token']
        )
    ) {
        http_response_code(403);
        exit("Invalid request.");
    }
}