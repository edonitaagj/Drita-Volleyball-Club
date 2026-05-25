<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'kvdrita');
define('DB_USER', 'root');
define('DB_PASS', '');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Lidhja me databazën dështoi: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');