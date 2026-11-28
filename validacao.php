<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION["cpf"])) {
    header("Location: index.php");
    exit;
}
?>