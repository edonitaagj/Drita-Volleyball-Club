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
$sessionDefaults = [
    'fan_xp'       => $user['xp'],
    'fan_yjet'     => $user['yjet'],
    'fan_nivel'    => $user['nivel'],
    'fan_cart'     => [],
    'fan_porosite' => [],
    'fan_tiketa'   => [],
    'fan_bonuset'  => 0,
];
foreach ($sessionDefaults as $key => $default) {
    if (!isset($_SESSION[$key])) $_SESSION[$key] = $default;
}

$xp      = (int)$_SESSION['fan_xp'];
$yjet    = (int)$_SESSION['fan_yjet'];
$nivel   = $_SESSION['fan_nivel'];
$zbritja = $nivelet[$yjet]['zbritja'];
$bonuset = $_SESSION['fan_bonuset'];


$produktet = [
    ['id' => 1,  'emri' => 'Fanellë Drita Home',    'cmimi' => 35.00, 'foto' => 'flannel',       'kategori' => 'Fanella'],
    ['id' => 2,  'emri' => 'Pantallona Home',        'cmimi' => 20.00, 'foto' => 'shorts',        'kategori' => 'Veshje'],
    ['id' => 3,  'emri' => 'Fanellë Drita Away',     'cmimi' => 40.00, 'foto' => 'flannelDrita2', 'kategori' => 'Fanella'],
    ['id' => 4,  'emri' => 'Pantallona Away',        'cmimi' => 30.00, 'foto' => 'shortsDrita2',  'kategori' => 'Veshje'],
    ['id' => 5,  'emri' => 'Bluzë Drita',            'cmimi' => 12.00, 'foto' => 'blouseDrita2',  'kategori' => 'Veshje'],
    ['id' => 6,  'emri' => 'Duks Drita',             'cmimi' => 30.00, 'foto' => 'hoodie',        'kategori' => 'Veshje'],
    ['id' => 7,  'emri' => 'Xhaketë Drita',          'cmimi' => 40.00, 'foto' => 'jacket',        'kategori' => 'Veshje'],
    ['id' => 8,  'emri' => 'Kapelë Drita',           'cmimi' => 5.00,  'foto' => 'cap',           'kategori' => 'Aksesor'],
    ['id' => 9,  'emri' => 'Duks i kaltër Drita',   'cmimi' => 40.00, 'foto' => 'hoodieDrita2',  'kategori' => 'Veshje'],
    ['id' => 10, 'emri' => 'Jelek Drita',            'cmimi' => 35.00, 'foto' => 'pufferJacket',  'kategori' => 'Veshje'],
    ['id' => 11, 'emri' => 'Çantë shpine Drita',     'cmimi' => 25.00, 'foto' => 'backpack',      'kategori' => 'Aksesor'],
    ['id' => 12, 'emri' => 'Qorape sportive',        'cmimi' => 7.00,  'foto' => 'socks',         'kategori' => 'Aksesor'],
    ['id' => 13, 'emri' => 'Mbajtëse çelësash',      'cmimi' => 5.00,  'foto' => 'keychain',      'kategori' => 'Aksesor'],
    ['id' => 14, 'emri' => 'Shishe Uji Sportive',    'cmimi' => 6.00,  'foto' => 'waterbottle',   'kategori' => 'Aksesor'],
    ['id' => 15, 'emri' => 'Mbështjellëse telefoni', 'cmimi' => 3.00,  'foto' => 'phonecase',     'kategori' => 'Aksesor'],
];
$ndeshjet = [
    ['id' => 1, 'kundershtar' => 'KV Prizreni', 'data' => '26.04.2025', 'ora' => '18:00', 'vend' => 'Gjilan', 'tiket_cmimi' => 12.00, 'stadium' => 'Stadiumi i Qytetit'],
    ['id' => 2, 'kundershtar' => 'KV Peja',     'data' => '03.05.2025', 'ora' => '16:00', 'vend' => 'Gjilan', 'tiket_cmimi' => 12.00, 'stadium' => 'Stadiumi i Qytetit'],
];

// ── PLACEHOLDER PËR IMAZHE ────────────────────────────────────
define('IMG_PLACEHOLDER', "data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22200%22><rect fill=%22%231a2538%22 width=%22300%22 height=%22200%22/><text fill=%22%237a8fa8%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 font-size=%2216%22>No Image</text></svg>");
define('IMG_PLACEHOLDER_SMALL', "data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2250%22><rect fill=%22%231a2538%22 width=%2250%22 height=%2250%22/></svg>");
$msg             = '';
$msgType         = 'info';
$showPaymentModal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. Shto në shportë
    if ($action === 'shto_cart') {
        $pid   = (int)$_POST['produkt_id'];
        $sasia = (int)($_POST['sasia'] ?? 1);

        foreach ($produktet as $p) {
            if ($p['id'] !== $pid) continue;

            $cmimi_final = round($p['cmimi'] * (1 - $zbritja / 100), 2);
            $found = false;

            foreach ($_SESSION['fan_cart'] as &$item) {
                if ($item['id'] === $pid) {
                    $item['sasia'] += $sasia;
                    $found = true;
                    break;
                }
            }
            unset($item);

            if (!$found) {
                $_SESSION['fan_cart'][] = [
                    'id'              => $pid,
                    'emri'            => $p['emri'],
                    'foto'            => $p['foto'],
                    'cmimi_origjinal' => $p['cmimi'],
                    'cmimi_final'     => $cmimi_final,
                    'sasia'           => $sasia,
                    'kategori'        => $p['kategori'],
                ];
            }

            $msg     = "✅ {$p['emri']} u shtua në shportë!";
            $msgType = 'success';
            break;
        }
    }
      if ($action === 'perditeso_sasi') {
        $idx      = (int)$_POST['cart_idx'];
        $sasia_re = (int)$_POST['sasia_re'];

        if (isset($_SESSION['fan_cart'][$idx])) {
            if ($sasia_re > 0) {
                $_SESSION['fan_cart'][$idx]['sasia'] = $sasia_re;
            } else {
                array_splice($_SESSION['fan_cart'], $idx, 1);
            }
        }
    }

    // 3. Fshi nga shporta
    if ($action === 'fshi_cart') {
        $idx = (int)$_POST['cart_idx'];
        if (isset($_SESSION['fan_cart'][$idx])) {
            $emri_produktit = $_SESSION['fan_cart'][$idx]['emri'];
            array_splice($_SESSION['fan_cart'], $idx, 1);
            $msg     = "🗑️ {$emri_produktit} u hoq nga shporta!";
            $msgType = 'warning';
        }
    }

    // 4. Pastro shportën
    if ($action === 'pastro_cart') {
        $_SESSION['fan_cart'] = [];
        $msg     = "Shporta u pastrua!";
        $msgType = 'info';
    }
     if ($action === 'bli_tiket') {
        $ndId           = (int)$_POST['ndeshja_id'];
        $sasia_tiketave = (int)($_POST['sasia_tiketave'] ?? 1);
        $xp_fituar      = 20 * $sasia_tiketave;

        foreach ($ndeshjet as $nd) {
            if ($nd['id'] !== $ndId) continue;

            for ($i = 0; $i < $sasia_tiketave; $i++) {
                $_SESSION['fan_tiketa'][] = [
                    'kodi'    => 'KVD-' . strtoupper(substr(uniqid(), -6)),
                    'ndeshja' => $nd['kundershtar'],
                    'data'    => $nd['data'],
                    'ora'     => $nd['ora'],
                    'statusi' => 'Rezervuar',
                    'cmimi'   => $nd['tiket_cmimi'],
                ];
            }

            $_SESSION['fan_xp'] += $xp_fituar;
            $_SESSION['fan_bonuset']++;
            $msg = "🎫 {$sasia_tiketave} tiketë(a) për ndeshjen kundër {$nd['kundershtar']} u rezervuan! +{$xp_fituar} XP";
            break;
        }

        header("Location: fan-dashboard.php?s=tiketa&msg=" . urlencode($msg));
        exit;
    }
       if ($action === 'finalizo_pagesen_bankare') {
        $cart_items     = $_SESSION['fan_cart'] ?? [];
        $emri_karteles  = trim($_POST['emri_karteles'] ?? '');
        $numri_karteles = preg_replace('/\s+/', '', $_POST['numri_karteles'] ?? '');
        $data_skadimit  = trim($_POST['data_skadimit'] ?? '');
        $cvv            = trim($_POST['cvv'] ?? '');

        $errors = [];

        if (empty($emri_karteles))
            $errors[] = "Emri në kartelë është i detyrueshëm!";

        if (empty($numri_karteles) || strlen($numri_karteles) !== 16 || !ctype_digit($numri_karteles))
            $errors[] = "Numri i kartelës duhet të ketë 16 shifra! (Aktualisht: " . strlen($numri_karteles) . " shifra)";

        if (empty($data_skadimit) || !preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $data_skadimit))
            $errors[] = "Data e skadimit duhet të jetë në formatin MM/YY!";

        if (empty($cvv) || strlen($cvv) != 3 || !ctype_digit($cvv))
            $errors[] = "CVV duhet të ketë 3 shifra!";

        if (empty($cart_items))
            $errors[] = "Shporta është e zbrazët!";

        if (!empty($errors)) {
            $msg              = implode("<br>", $errors);
            $msgType          = 'error';
            $showPaymentModal = true;
        } else {
            $total = array_reduce($cart_items, fn($c, $i) => $c + ($i['cmimi_final'] * $i['sasia']), 0);

            $zbritje_bonus = 0;
            if ($bonuset >= 5) {
                $zbritje_bonus = $total * 0.20;
                $total        -= $zbritje_bonus;
                $_SESSION['fan_bonuset'] = 0;
            }

            $xp_fituar      = (int)round($total * 2);
            $kartela_masked = substr($numri_karteles, 0, 4) . ' **** **** ' . substr($numri_karteles, -4);

            $_SESSION['fan_porosite'][] = [
                'id'               => 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                'data'             => date('d.m.Y H:i'),
                'total'            => $total,
                'statusi'          => 'Paguar (Online)',
                'produkte'         => array_map(fn($i) => $i['emri'] . ' x' . $i['sasia'], $cart_items),
                'zbritje_aplikuar' => $zbritje_bonus > 0 ? '20% Bonus + ' . $zbritja . '% Fan' : $zbritja . '% Fan',
                'kartela'          => $kartela_masked,
                'metoda'           => 'Kartë Bankare',
            ];

            $_SESSION['fan_xp']  += $xp_fituar;
            $_SESSION['fan_cart'] = [];

            header("Location: fan-dashboard.php?s=blerjet&success=1&xp_fituar={$xp_fituar}&total={$total}&kartela=" . urlencode($kartela_masked));
            exit;
        }
    }
}
$xp = (int)$_SESSION['fan_xp'];
foreach ($nivelet as $y => $n) {
    if ($xp >= $n['xp_min']) {
        $yjet  = $y;
        $nivel = $n['emri'];
    }
}
$_SESSION['fan_yjet']  = $yjet;
$_SESSION['fan_nivel'] = $nivel;
$zbritja               = $nivelet[$yjet]['zbritja'];

// ── LLOGARIT SHPORTËN ──────────────────────────────────────────
$cart_items  = $_SESSION['fan_cart'] ?? [];
$cart_total  = array_reduce($cart_items, fn($c, $i) => $c + ($i['cmimi_final'] * $i['sasia']), 0);
$cart_count  = array_reduce($cart_items, fn($c, $i) => $c + $i['sasia'], 0);
$zbritje_bonus = ($bonuset >= 5 && $cart_total > 0) ? $cart_total * 0.20 : 0;

$activeSection = $_GET['s'] ?? 'home';

// ── PROGRES XP ────────────────────────────────────────────────
$nextLevel       = isset($nivelet[$yjet + 1]) ? $nivelet[$yjet + 1]['xp_min'] : $nivelet[$yjet]['xp_min'];
$currentLevelMin = $nivelet[$yjet]['xp_min'];
$progress        = $nextLevel > $currentLevelMin
    ? min(100, (($xp - $currentLevelMin) / ($nextLevel - $currentLevelMin)) * 100)
    : 100;
?>