<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($_SESSION['user_login'])) {
    unset($_SESSION['user_login']);
}
session_destroy();
header('Location: index.php');
exit;
