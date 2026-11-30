<?php
require_once 'common.php';

if (isset($_SESSION['matric'])) {
    header("Location: users.php");
} else {
    header("Location: login.php");
}

exit();