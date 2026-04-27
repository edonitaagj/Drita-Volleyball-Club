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
$nivelet = [
    0 => ['emri' => 'Fan i Ri',      'xp_min' => 0,    'zbritja' => 0,  'ngjyra' => '#7a8fa8', 'ikon' => '🌟'],
    1 => ['emri' => 'Fan Aktiv',     'xp_min' => 200,  'zbritja' => 5,  'ngjyra' => '#26c676', 'ikon' => '⭐'],
    2 => ['emri' => 'Fan Besnik',    'xp_min' => 500,  'zbritja' => 10, 'ngjyra' => '#1e6fc5', 'ikon' => '💫'],
    3 => ['emri' => 'Super Fan',     'xp_min' => 1000, 'zbritja' => 15, 'ngjyra' => '#FFD700', 'ikon' => '👑'],
    4 => ['emri' => 'Fan Legjendar', 'xp_min' => 2000, 'zbritja' => 20, 'ngjyra' => '#ff9f43', 'ikon' => '🏆'],
    5 => ['emri' => 'Fan VIP',       'xp_min' => 4000, 'zbritja' => 25, 'ngjyra' => '#a29bfe', 'ikon' => '💎'],
];