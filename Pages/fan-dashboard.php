<?php
session_start();
$pageTitle = 'Fan Dashboard';

if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'name'         => 'Arton Fazliu',
        'username'     => 'arton_fan',
        'email'        => 'arton@fanclub.com',
        'role'         => 'fan',
        'xp'           => 740,
        'yjet'         => 3,
        'nivel'        => 'Super Fan',
        'member_since' => '2024-01-15'
    ];
    $_SESSION['kyqur_ne'] = date('Y-m-d H:i:s');
}

$user = $_SESSION['user'];