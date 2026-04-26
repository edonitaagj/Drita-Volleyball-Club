<?php
function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../Pages/login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['user']['role'] !== 'admin') {
        die("<h2 style='color:red;text-align:center;padding:50px'>⛔ Nuk keni qasje!</h2>");
    }
}