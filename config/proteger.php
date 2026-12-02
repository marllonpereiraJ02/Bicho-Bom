<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['funcionario_id'])) {
    header("Location: login.html");
    exit;
}
?>
