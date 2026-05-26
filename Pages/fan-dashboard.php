<?php
session_start();
$pageTitle = 'Fan Dashboard';

require_once '../includes/config.php';

// 1. Load all settings from DB
$settings = [];
$gs = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
if ($gs) {
    while ($g = mysqli_fetch_assoc($gs)) {
        $settings[$g['setting_key']] = $g['setting_value'];
    }
}

// 2. TRY LOADING LEVELS FIRST
$nivelet = [];
$lvl_res = mysqli_query($conn, "SELECT emri, xp_min, zbritja, ngjyra, ikon FROM nivelet ORDER BY xp_min ASC");
if ($lvl_res && mysqli_num_rows($lvl_res) > 0) {
    $i = 0;
    while ($lr = mysqli_fetch_assoc($lvl_res)) {
        $nivelet[$i] = [
            'emri'    => $lr['emri']    ?? 'Nivel ' . $i,
            'xp_min'  => (int)($lr['xp_min']  ?? 0),
            'zbritja' => (int)($lr['zbritja'] ?? 0),
            'ngjyra'  => $lr['ngjyra']  ?? '#7a8fa8',
            'ikon'    => $lr['ikon']    ?? '🌟'
        ];
        $i++;
    }
} else {
    $nivelet = [
        0 => ['emri' => 'Fan i Ri',       'xp_min' => 0,    'zbritja' => 0,  'ngjyra' => '#7a8fa8', 'ikon' => '🌟'],
        1 => ['emri' => 'Fan Aktiv',      'xp_min' => 200,  'zbritja' => 5,  'ngjyra' => '#26c676', 'ikon' => '⭐'],
        2 => ['emri' => 'Fan Besnik',     'xp_min' => 500,  'zbritja' => 10, 'ngjyra' => '#1e6fc5', 'ikon' => '💫'],
        3 => ['emri' => 'Super Fan',      'xp_min' => 1000, 'zbritja' => 15, 'ngjyra' => '#FFD700', 'ikon' => '👑'],
        4 => ['emri' => 'Fan Legjendar',  'xp_min' => 2000, 'zbritja' => 20, 'ngjyra' => '#ff9f43', 'ikon' => '🏆'],
        5 => ['emri' => 'Fan VIP',        'xp_min' => 4000, 'zbritja' => 25, 'ngjyra' => '#a29bfe', 'ikon' => '💎'],
    ];
}

// 3. Guest/default user values
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [
        'name'         => $settings['guest_name']         ?? 'Vizitor',
        'username'     => $settings['guest_username']     ?? '',
        'email'        => $settings['guest_email']        ?? '',
        'role'         => $settings['guest_role']         ?? 'fan',
        'xp'           => (int)($settings['guest_xp']    ?? 0),
        'yjet'         => (int)($settings['guest_yjet']  ?? 0),
        'nivel'        => $settings['guest_nivel']        ?? ($nivelet[0]['emri'] ?? 'Fan i Ri'),
        'member_since' => $settings['guest_member_since'] ?? date('Y-m-d')
    ];
    $_SESSION['kyqur_ne'] = date('Y-m-d H:i:s');
}

$user = $_SESSION['user'];

$xp_per_ticket        = isset($settings['xp_per_ticket'])        ? (int)$settings['xp_per_ticket']        : 20;
$default_ticket_price = isset($settings['default_ticket_price']) ? (float)$settings['default_ticket_price'] : 12.00;

// --- Sync session user with DB (if logged in) ---------------------------------
if (!empty($_SESSION['user']['username'])) {
    $uname = $_SESSION['user']['username'];
    $stmt  = mysqli_prepare($conn, "SELECT id, username, emri, email, role, xp, yjet, nivel, created_at FROM users WHERE username = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $uname);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            $_SESSION['user'] = [
                'id'           => (int)$row['id'],
                'name'         => $row['emri'],
                'username'     => $row['username'],
                'email'        => $row['email'],
                'role'         => $row['role'],
                'xp'           => (int)$row['xp'],
                'yjet'         => (int)$row['yjet'],
                'nivel'        => $row['nivel'],
                'member_since' => date('Y-m-d', strtotime($row['created_at']))
            ];
            $user = $_SESSION['user'];
        }
        mysqli_stmt_close($stmt);
    }
}

// 4. Session defaults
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

// 5. Determine level dynamically
$xp    = (int)$_SESSION['fan_xp'];
$yjet  = 0;
$nivel = $nivelet[0]['emri'];

foreach ($nivelet as $y => $n) {
    if ($xp >= $n['xp_min']) {
        $yjet  = $y;
        $nivel = $n['emri'];
    }
}
$_SESSION['fan_yjet']  = $yjet;
$_SESSION['fan_nivel'] = $nivel;
$zbritja               = $nivelet[$yjet]['zbritja'];
$bonuset               = $_SESSION['fan_bonuset'];

// Load products
$produktet = [];
$p_res = mysqli_query($conn, "SELECT id, emri, cmimi, foto, aktiv FROM produktet WHERE aktiv=1 ORDER BY cmimi ASC");
if ($p_res) {
    while ($pr = mysqli_fetch_assoc($p_res)) {
        $produktet[] = [
            'id'       => (int)$pr['id'],
            'emri'     => $pr['emri'],
            'cmimi'    => (float)$pr['cmimi'],
            'foto'     => $pr['foto'] ?? '',
            'kategori' => 'Produkt'
        ];
    }
}

// Load matches
$ndeshjet = [];
$n_res = mysqli_query($conn, "SELECT * FROM ndeshjet WHERE rezultati = '' ORDER BY data_ndeshjes ASC;");
if ($n_res) {
    while ($nr = mysqli_fetch_assoc($n_res)) {
        $tprice     = isset($nr['tiket_cmimi']) ? (float)$nr['tiket_cmimi'] : $default_ticket_price;
        $ndeshjet[] = [
            'id'           => (int)$nr['id'],
            'kundershtar'  => trim(($nr['ekipi_mysafir'] ?: $nr['ekipi_shtepi']) ?: 'Kundërshtar'),
            'data'         => $nr['data_ndeshjes'] ? date('d.m.Y', strtotime($nr['data_ndeshjes'])) : '',
            'ora'          => $nr['ora']  ?? '',
            'vend'         => $nr['salla'] ?? '',
            'tiket_cmimi'  => $tprice,
            'stadium'      => $nr['salla'] ?? ''
        ];
    }
}

// Load user tickets and orders
$user_tiketa   = [];
$user_orders   = [];
$tickets_count = 0;
$orders_count  = 0;
$fan_id        = $_SESSION['user']['id'] ?? null;

if ($fan_id) {
    $t_stmt = mysqli_prepare($conn, "SELECT id,kodi,paketa,sasia,cmimi_total,metoda_pageses,created_at FROM tiketa WHERE fan_id = ? ORDER BY created_at DESC");
    if ($t_stmt) {
        mysqli_stmt_bind_param($t_stmt, 'i', $fan_id);
        mysqli_stmt_execute($t_stmt);
        $t_res = mysqli_stmt_get_result($t_stmt);
        while ($t = mysqli_fetch_assoc($t_res)) { $user_tiketa[] = $t; }
        mysqli_stmt_close($t_stmt);
    }

    $o_stmt = mysqli_prepare($conn, "SELECT b.id,b.produkt_id,b.sasia,b.cmimi_total,b.created_at,p.emri AS produkt_emri FROM blerjet b LEFT JOIN produktet p ON p.id=b.produkt_id WHERE b.fan_id = ? ORDER BY b.created_at DESC");
    if ($o_stmt) {
        mysqli_stmt_bind_param($o_stmt, 'i', $fan_id);
        mysqli_stmt_execute($o_stmt);
        $o_res = mysqli_stmt_get_result($o_stmt);
        while ($o = mysqli_fetch_assoc($o_res)) { $user_orders[] = $o; }
        mysqli_stmt_close($o_stmt);
    }

    $tickets_count = count($user_tiketa);
    $orders_count  = count($user_orders);
} else {
    $tickets_count = count($_SESSION['fan_tiketa']   ?? []);
    $orders_count  = count($_SESSION['fan_porosite'] ?? []);
}

define('IMG_PLACEHOLDER',       "data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22200%22><rect fill=%22%231a2538%22 width=%22300%22 height=%22200%22/><text fill=%22%237a8fa8%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 font-size=%2216%22>No Image</text></svg>");
define('IMG_PLACEHOLDER_SMALL', "data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2250%22><rect fill=%22%231a2538%22 width=%2250%22 height=%2250%22/></svg>");
$imagesDir = realpath(__DIR__ . '/../images');

function getImageUrl(string $fileName, string $imagesDir)
{
    if (empty($fileName)) return IMG_PLACEHOLDER;
    $candidates = [];
    if (preg_match('/\.[a-zA-Z0-9]{2,5}$/', $fileName)) {
        $candidates[] = $fileName;
    } else {
        $candidates[] = $fileName . '.png';
        $candidates[] = $fileName . '.jpg';
        $candidates[] = $fileName . '.jpeg';
        $candidates[] = $fileName . '.webp';
        $candidates[] = $fileName . '.gif';
    }
    foreach ($candidates as $c) {
        $path = $imagesDir . DIRECTORY_SEPARATOR . $c;
        if (is_file($path)) return '../images/' . $c;
    }
    return IMG_PLACEHOLDER;
}

$msg              = '';
$msgType          = 'info';
$showPaymentModal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ── SHTO NE SHPORTE ──────────────────────────────────────────────────────
    if ($action === 'shto_cart') {
        $pid   = (int)$_POST['produkt_id'];
        $sasia = (int)($_POST['sasia'] ?? 1);

        foreach ($produktet as $p) {
            if ($p['id'] !== $pid) continue;
            $cmimi_final = round($p['cmimi'] * (1 - $zbritja / 100), 2);
            $found = false;
            foreach ($_SESSION['fan_cart'] as &$item) {
                if ($item['id'] === $pid) { $item['sasia'] += $sasia; $found = true; break; }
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

    // ── PERDITESO SASINE ─────────────────────────────────────────────────────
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

    // ── FSHI NGA SHPORTE ─────────────────────────────────────────────────────
    if ($action === 'fshi_cart') {
        $idx = (int)$_POST['cart_idx'];
        if (isset($_SESSION['fan_cart'][$idx])) {
            $emri_produktit = $_SESSION['fan_cart'][$idx]['emri'];
            array_splice($_SESSION['fan_cart'], $idx, 1);
            $msg     = "🗑️ {$emri_produktit} u hoq nga shporta!";
            $msgType = 'warning';
        }
    }

    // ── PASTRO SHPORTEN ──────────────────────────────────────────────────────
    if ($action === 'pastro_cart') {
        $_SESSION['fan_cart'] = [];
        $msg     = "Shporta u pastrua!";
        $msgType = 'info';
    }

    // ── BLI TIKET ────────────────────────────────────────────────────────────
    if ($action === 'bli_tiket') {
        $ndId           = (int)$_POST['ndeshja_id'];
        $sasia_tiketave = (int)($_POST['sasia_tiketave'] ?? 1);
        $xp_fituar      = ($xp_per_ticket ?? 20) * $sasia_tiketave;
        $found          = null;

        foreach ($ndeshjet as $nd) {
            if ($nd['id'] === $ndId) { $found = $nd; break; }
        }

        if ($found) {
            $kod         = 'KVD-' . strtoupper(substr(uniqid(), -6));
            $paketa      = $found['kundershtar'];
            $cmimi_total = $sasia_tiketave * ($found['tiket_cmimi'] ?? 0);
            $metoda      = 'rezervim';

            if ($fan_id) {
                $ins = mysqli_prepare($conn, "INSERT INTO tiketa (kodi, fan_id, paketa, sasia, cmimi_total, metoda_pageses) VALUES (?, ?, ?, ?, ?, ?)");
                if ($ins) { mysqli_stmt_bind_param($ins, 'sisids', $kod, $fan_id, $paketa, $sasia_tiketave, $cmimi_total, $metoda); mysqli_stmt_execute($ins); mysqli_stmt_close($ins); }
            } else {
                $ins = mysqli_prepare($conn, "INSERT INTO tiketa (kodi, fan_id, paketa, sasia, cmimi_total, metoda_pageses) VALUES (?, NULL, ?, ?, ?, ?)");
                if ($ins) { mysqli_stmt_bind_param($ins, 'siids', $kod, $paketa, $sasia_tiketave, $cmimi_total, $metoda); mysqli_stmt_execute($ins); mysqli_stmt_close($ins); }
            }

            $_SESSION['fan_xp'] += $xp_fituar;
            $_SESSION['fan_bonuset']++;
            $msg = "🎫 {$sasia_tiketave} tiketë(a) për ndeshjen kundër {$found['kundershtar']} u rezervuan! +{$xp_fituar} XP";
        } else {
            $msg = "Ndeshja nuk u gjet.";
        }

        header("Location: fan-dashboard.php?s=tiketa&msg=" . urlencode($msg));
        exit;
    }

    // ── FINALIZO PAGESEN BANKARE ─────────────────────────────────────────────
    if ($action === 'finalizo_pagesen_bankare') {
        $cart_items     = $_SESSION['fan_cart'] ?? [];
        $emri_karteles  = trim($_POST['emri_karteles'] ?? '');
        $numri_karteles = preg_replace('/\s+/', '', $_POST['numri_karteles'] ?? '');
        $data_skadimit  = trim($_POST['data_skadimit'] ?? '');
        $cvv            = trim($_POST['cvv'] ?? '');
        $errors         = [];

        if (empty($emri_karteles))
            $errors[] = "Emri në kartelë është i detyrueshëm!";
        if (empty($numri_karteles) || strlen($numri_karteles) !== 16 || !ctype_digit($numri_karteles))
            $errors[] = "Numri i kartelës duhet të ketë 16 shifra!";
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

            foreach ($cart_items as $ci) {
                $produkt_id = (int)($ci['id']         ?? 0);
                $sasia_item = (int)($ci['sasia']       ?? 1);
                $cmimi_item = (float)($ci['cmimi_final'] ?? 0) * $sasia_item;

                if ($fan_id) {
                    $b_stmt = mysqli_prepare($conn, "INSERT INTO blerjet (fan_id, produkt_id, sasia, cmimi_total) VALUES (?, ?, ?, ?)");
                    if ($b_stmt) { mysqli_stmt_bind_param($b_stmt, 'iiid', $fan_id, $produkt_id, $sasia_item, $cmimi_item); mysqli_stmt_execute($b_stmt); mysqli_stmt_close($b_stmt); }
                } else {
                    $b_stmt = mysqli_prepare($conn, "INSERT INTO blerjet (fan_id, produkt_id, sasia, cmimi_total) VALUES (NULL, ?, ?, ?)");
                    if ($b_stmt) { mysqli_stmt_bind_param($b_stmt, 'iid', $produkt_id, $sasia_item, $cmimi_item); mysqli_stmt_execute($b_stmt); mysqli_stmt_close($b_stmt); }
                }
            }

            $_SESSION['fan_xp']   += $xp_fituar;
            $_SESSION['fan_cart']  = [];

            header("Location: fan-dashboard.php?s=blerjet&success=1&xp_fituar={$xp_fituar}&total={$total}&kartela=" . urlencode($kartela_masked));
            exit;
        }
    }
}

$cart_items    = $_SESSION['fan_cart'] ?? [];
$cart_total    = array_reduce($cart_items, fn($c, $i) => $c + ($i['cmimi_final'] * $i['sasia']), 0);
$cart_count    = array_reduce($cart_items, fn($c, $i) => $c + $i['sasia'], 0);
$zbritje_bonus = ($bonuset >= 5 && $cart_total > 0) ? $cart_total * 0.20 : 0;

$activeSection = $_GET['s'] ?? 'home';

// XP progress bar
$nextLevel       = isset($nivelet[$yjet + 1]) ? $nivelet[$yjet + 1]['xp_min'] : $nivelet[$yjet]['xp_min'];
$currentLevelMin = $nivelet[$yjet]['xp_min'];
$progress        = $nextLevel > $currentLevelMin
    ? min(100, (($xp - $currentLevelMin) / ($nextLevel - $currentLevelMin)) * 100)
    : 100;
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KV Drita | Fan Zone</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../Design/fan-dashboard.css">
    <style>
        /* ── EMAIL CONTACT SECTION ────────────────────────────────────────── */
        .email-form-card {
            background: var(--card-bg, #1a2538);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 2rem;
            max-width: 720px;
            margin: 0 auto;
        }
        .info-notice {
            background: rgba(55,138,221,0.12);
            border: 1px solid rgba(55,138,221,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: #85b7eb;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .info-notice i { margin-top: 2px; flex-shrink: 0; }
        .email-form-card .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .email-form-card .form-group {
            margin-bottom: 1.2rem;
        }
        .email-form-card .form-group label {
            display: block;
            font-size: 13px;
            color: #7a8fa8;
            margin-bottom: 7px;
            font-weight: 500;
        }
        .email-form-card .form-group input,
        .email-form-card .form-group textarea,
        .email-form-card .form-group select {
            width: 100%;
            padding: 10px 14px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: #e0e6f0;
            font-size: 14px;
            font-family: inherit;
            transition: border 0.2s;
            box-sizing: border-box;
        }
        .email-form-card .form-group input:focus,
        .email-form-card .form-group textarea:focus {
            outline: none;
            border-color: #378add;
            box-shadow: 0 0 0 3px rgba(55,138,221,0.15);
        }
        .email-form-card .form-group textarea {
            resize: vertical;
            min-height: 140px;
        }
        .subject-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .stag {
            font-size: 12px;
            padding: 5px 14px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            cursor: pointer;
            color: #7a8fa8;
            background: transparent;
            transition: all 0.2s;
            user-select: none;
        }
        .stag.active,
        .stag:hover {
            background: rgba(55,138,221,0.2);
            border-color: #378add;
            color: #85b7eb;
        }
        .email-form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            flex-wrap: wrap;
            gap: 12px;
        }
        .secure-note {
            font-size: 12px;
            color: #7a8fa8;
        }
        .secure-note i { margin-right: 4px; }
        .btn-send-email {
            background: rgba(55,138,221,0.15);
            border: 1px solid rgba(55,138,221,0.4);
            color: #85b7eb;
            padding: 11px 28px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-send-email:hover:not(:disabled) {
            background: rgba(55,138,221,0.3);
            border-color: #378add;
            color: #ffffff;
        }
        .btn-send-email:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .contact-success {
            text-align: center;
            padding: 50px 20px;
            display: none;
        }
        .contact-success .success-icon {
            font-size: 60px;
            margin-bottom: 20px;
            display: block;
        }
        .contact-success h3 {
            color: #26c676;
            font-size: 22px;
            margin-bottom: 12px;
        }
        .contact-success p {
            color: #7a8fa8;
            font-size: 15px;
            margin-bottom: 20px;
        }
        @media (max-width: 600px) {
            .email-form-card .form-row-2 { grid-template-columns: 1fr; }
            .email-form-card { padding: 1.2rem; }
        }
    </style>
</head>
<body>

<!-- ══ PAYMENT MODAL ══════════════════════════════════════════════════════ -->
<div class="payment-modal-overlay" id="paymentModal" style="display:<?= $showPaymentModal ? 'flex' : 'none' ?>">
    <div class="payment-modal">
        <div class="payment-modal-header">
            <h3><i class="fa fa-shield-alt"></i> Pagesë e Sigurt</h3>
            <button class="close-modal" onclick="closePaymentModal()">&times;</button>
        </div>

        <div class="card-icons">
            <i class="fab fa-cc-visa"></i>
            <i class="fab fa-cc-mastercard"></i>
            <i class="fab fa-cc-amex"></i>
        </div>

        <p style="color:#7a8fa8;margin-bottom:20px;font-size:14px;">
            Totali për tu paguar:
            <strong style="color:var(--gold);font-size:22px;">
                €<?= number_format($cart_total - $zbritje_bonus, 2) ?>
            </strong>
            <?php if ($bonuset >= 5): ?>
                <br><span style="color:var(--success);">🎉 Zbritje Bonus 20% e aplikuar!</span>
            <?php endif; ?>
        </p>

        <form id="paymentForm" method="POST" onsubmit="return processPayment(event)">
            <input type="hidden" name="action" value="finalizo_pagesen_bankare">

            <div class="form-group">
                <label>Emri mbi Kartelë</label>
                <input type="text" name="emri_karteles" placeholder="ARTOM FAZLIU" required autocomplete="cc-name">
            </div>
            <div class="form-group">
                <label>Numri i Kartelës</label>
                <input type="text" name="numri_karteles" id="cardNumber"
                       placeholder="4444 5555 6666 7777" maxlength="19" required
                       autocomplete="off" oninput="formatCardNumber(this)">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Data e Skadimit</label>
                    <input type="text" name="data_skadimit" placeholder="MM/YY" maxlength="5"
                           required autocomplete="off" oninput="formatExpiry(this)">
                </div>
                <div class="form-group">
                    <label>CVV</label>
                    <input type="password" name="cvv" placeholder="***" maxlength="3"
                           required autocomplete="off"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
            </div>

            <button type="submit" class="btn-submit-payment" id="payButton">
                <span class="spinner" id="spinner"></span>
                <span class="processing-text" id="processingText">Duke përpunuar...</span>
                <span id="buttonText"><i class="fa fa-lock"></i> KONFIRMO PAGESËN</span>
            </button>
        </form>
    </div>
</div>

<!-- ══ TOP BAR ════════════════════════════════════════════════════════════ -->
<div class="adm-topbar">
    <div>
        <div class="adm-title">FAN<span>DASHBOARD</span></div>
        <div style="font-size:13px;color:#7a8fa8;">Sesioni i hapur që nga: <?= $_SESSION['kyqur_ne'] ?? date('Y-m-d H:i:s') ?></div>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <div class="adm-user">
            <div class="adm-av"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div>
                <div style="font-size:13px;font-weight:600;"><?= htmlspecialchars($user['name']) ?></div>
                <div style="font-size:11px;color:var(--gold);"><?= strtoupper($user['role']) ?></div>
            </div>
        </div>
        <a href="homepage.php" class="btn btn-o">🏠 Kryefaqja</a>
        <a href="logout.php"   class="btn btn-r">🚪 Dil</a>
    </div>
</div>

<!-- ══ MAIN CONTAINER ═════════════════════════════════════════════════════ -->
<div class="container">

    <!-- Header / XP bar -->
    <header class="header">
        <div class="header-left">
            <h1>⚡ KV DRITA <span>FAN ZONE</span></h1>
            <p class="user-info">
                <?= htmlspecialchars($user['name']) ?> |
                <strong style="color:<?= $nivelet[$yjet]['ngjyra'] ?>"><?= $nivel ?></strong> |
                Anëtar që nga <?= $user['member_since'] ?? date('Y-m-d') ?>
            </p>
            <div class="level-bar">
                <div class="level-progress" style="width:<?= $progress ?>%"></div>
            </div>
            <small style="color:#7a8fa8;font-size:11px;">
                <?= $xp ?> / <?= $nextLevel ?> XP për nivelin tjetër
            </small>
        </div>
        <div style="display:flex;align-items:center;gap:15px;">
            <div class="xp-badge">
                <?= $nivelet[$yjet]['ikon'] ?> <?= number_format($xp) ?> XP
            </div>
        </div>
    </header>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🛍️</div>
            <div class="stat-value"><?= $orders_count ?></div>
            <div class="stat-label">Blerje Gjithsej</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎫</div>
            <div class="stat-value"><?= $tickets_count ?></div>
            <div class="stat-label">Tiketa të Blera</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-value"><?= $zbritja ?>%</div>
            <div class="stat-label">Zbritje Niveli</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-value"><?= $bonuset ?>/5</div>
            <div class="stat-label">Bonuse për Zbritje 20%</div>
        </div>
    </div>

    <!-- Alert messages -->
    <?php if ($msg): ?>
    <div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <i class="fa fa-check-circle"></i>
        Pagesa u krye me sukses! Ju fituat +<?= (int)$_GET['xp_fituar'] ?> XP.
        Totali: €<?= number_format((float)$_GET['total'], 2) ?>
        <?php if (isset($_GET['kartela'])): ?>
            <br><small>Kartela: <?= htmlspecialchars($_GET['kartela']) ?></small>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Navigation tabs -->
    <nav class="nav-tabs">
        <a href="?s=home"    class="nav-btn <?= $activeSection === 'home'    ? 'active' : '' ?>">
            <i class="fa fa-store"></i> Dyqani
        </a>
        <a href="?s=cart"    class="nav-btn <?= $activeSection === 'cart'    ? 'active' : '' ?>">
            <i class="fa fa-shopping-cart"></i> Shporta
            <?php if ($cart_count > 0): ?>
                <span class="badge"><?= $cart_count ?></span>
            <?php endif; ?>
        </a>
        <a href="?s=tiketa"  class="nav-btn <?= $activeSection === 'tiketa'  ? 'active' : '' ?>">
            <i class="fa fa-ticket"></i> Tiketa
        </a>
        <a href="?s=blerjet" class="nav-btn <?= $activeSection === 'blerjet' ? 'active' : '' ?>">
            <i class="fa fa-receipt"></i> Porositë e Mia
        </a>
        <a href="?s=kontakt" class="nav-btn <?= $activeSection === 'kontakt' ? 'active' : '' ?>">
            <i class="fa fa-envelope"></i> Kontakti
        </a>
    </nav>

    <!-- ══════════════════════════════════════════════════════════════════
         SEKSIONET
    ══════════════════════════════════════════════════════════════════════ -->

    <?php if ($activeSection === 'home' || $activeSection === ''): ?>
    <!-- ── DYQANI ────────────────────────────────────────────────────── -->
    <h2 class="section-title">
        <i class="fa fa-star" style="color:var(--gold)"></i>
        Produktet me Zbritje (<?= $zbritja ?>% - Niveli <?= $nivel ?>)
    </h2>
    <div class="product-grid">
        <?php foreach ($produktet as $produkt):
            $cmimi_zbritur = round($produkt['cmimi'] * (1 - $zbritja / 100), 2);
        ?>
        <div class="product-card">
            <?php if ($zbritja > 0): ?>
                <div class="product-discount-badge">-<?= $zbritja ?>%</div>
            <?php endif; ?>
            <img src="<?= htmlspecialchars(getImageUrl($produkt['foto'], $imagesDir)) ?>"
                 class="product-image"
                 alt="<?= htmlspecialchars($produkt['emri']) ?>"
                 onerror="this.src='<?= IMG_PLACEHOLDER ?>'">
            <div class="product-info">
                <div class="product-name"><?= htmlspecialchars($produkt['emri']) ?></div>
                <div class="product-price">€<?= number_format($cmimi_zbritur, 2) ?></div>
                <?php if ($zbritja > 0): ?>
                    <div class="product-original-price">€<?= number_format($produkt['cmimi'], 2) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="action"     value="shto_cart">
                    <input type="hidden" name="produkt_id" value="<?= $produkt['id'] ?>">
                    <button type="submit" class="btn-add-cart">
                        <i class="fa fa-cart-plus"></i> Shto në Shportë
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php elseif ($activeSection === 'cart'): ?>
    <!-- ── SHPORTA ──────────────────────────────────────────────────── -->
    <h2 class="section-title"><i class="fa fa-shopping-cart"></i> Shporta Juaj (<?= $cart_count ?> produkte)</h2>
    <?php if (empty($cart_items)): ?>
        <div style="text-align:center;padding:50px;color:#7a8fa8;">
            <i class="fa fa-shopping-cart" style="font-size:64px;margin-bottom:20px;display:block;"></i>
            <p style="font-size:18px;">Shporta është e zbrazët</p>
            <a href="?s=home" class="nav-btn" style="display:inline-block;margin-top:15px;">Shko te Dyqani</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produkti</th>
                    <th>Foto</th>
                    <th>Çmimi</th>
                    <th>Sasia</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $idx => $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['emri']) ?></td>
                    <td>
                        <img src="<?= htmlspecialchars(getImageUrl($item['foto'], $imagesDir)) ?>"
                             class="cart-product-img"
                             alt="<?= htmlspecialchars($item['emri']) ?>"
                             onerror="this.src='<?= IMG_PLACEHOLDER_SMALL ?>'">
                    </td>
                    <td>€<?= number_format($item['cmimi_final'], 2) ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action"   value="perditeso_sasi">
                            <input type="hidden" name="cart_idx" value="<?= $idx ?>">
                            <input type="number" name="sasia_re" value="<?= $item['sasia'] ?>" min="1" max="10" class="qty-input" onchange="this.form.submit()">
                        </form>
                    </td>
                    <td>€<?= number_format($item['cmimi_final'] * $item['sasia'], 2) ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action"   value="fshi_cart">
                            <input type="hidden" name="cart_idx" value="<?= $idx ?>">
                            <button type="submit" class="btn-remove"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div style="display:flex;justify-content:space-between;margin-bottom:15px;">
                <span>Nëntotali:</span><span>€<?= number_format($cart_total, 2) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:15px;color:var(--gold);">
                <span>Zbritja e Nivelit (<?= $zbritja ?>%):</span>
                <span>-€<?= number_format(array_reduce($cart_items, fn($c, $i) => $c + (($i['cmimi_origjinal'] - $i['cmimi_final']) * $i['sasia']), 0), 2) ?></span>
            </div>
            <?php if ($bonuset >= 5): ?>
            <div style="display:flex;justify-content:space-between;margin-bottom:15px;color:var(--success);">
                <span>🎉 Zbritje Bonus (20%):</span>
                <span>-€<?= number_format($zbritje_bonus, 2) ?></span>
            </div>
            <?php endif; ?>
            <hr style="border-color:rgba(255,255,255,0.1);margin:15px 0;">
            <div style="display:flex;justify-content:space-between;font-size:22px;font-weight:700;color:var(--gold);">
                <span>TOTALI:</span>
                <span>€<?= number_format($cart_total - $zbritje_bonus, 2) ?></span>
            </div>
            <button onclick="openPaymentModal()" class="checkout-btn">
                <i class="fa fa-lock"></i> Vazhdo në Pagesë
            </button>
        </div>
    <?php endif; ?>

    <?php elseif ($activeSection === 'tiketa'): ?>
    <!-- ── TIKETA ───────────────────────────────────────────────────── -->
    <h2 class="section-title"><i class="fa fa-ticket"></i> Tiketa të Disponueshme</h2>
    <div class="product-grid">
        <?php foreach ($ndeshjet as $ndeshja): ?>
        <div class="ticket-card">
            <h3 style="color:var(--gold);margin-bottom:15px;">🏟️ <?= htmlspecialchars($ndeshja['kundershtar']) ?></h3>
            <p><i class="fa fa-calendar"></i> <?= $ndeshja['data'] ?></p>
            <p><i class="fa fa-clock"></i> <?= $ndeshja['ora'] ?></p>
            <p><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($ndeshja['stadium']) ?></p>
            <p style="font-size:20px;color:var(--gold);margin:15px 0;">€<?= number_format($ndeshja['tiket_cmimi'], 2) ?></p>
            <form method="POST">
                <input type="hidden" name="action"     value="bli_tiket">
                <input type="hidden" name="ndeshja_id" value="<?= $ndeshja['id'] ?>">
                <input type="number" name="sasia_tiketave" value="1" min="1" max="5"
                       style="width:100%;padding:10px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:white;border-radius:10px;margin-bottom:10px;text-align:center;">
                <button type="submit" class="btn-add-cart" style="width:100%;">
                    <i class="fa fa-ticket"></i> Rezervo Tiketë (+20 XP)
                </button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>

    <?php elseif ($activeSection === 'blerjet'): ?>
    <!-- ── POROSITË ─────────────────────────────────────────────────── -->
    <h2 class="section-title"><i class="fa fa-receipt"></i> Porositë e Mia</h2>
    <?php if (empty($user_orders)): ?>
        <div style="text-align:center;padding:50px;color:#7a8fa8;">
            <i class="fa fa-box-open" style="font-size:64px;margin-bottom:20px;display:block;"></i>
            <p style="font-size:18px;">Nuk keni asnjë porosi ende</p>
            <a href="?s=home" class="nav-btn" style="display:inline-block;margin-top:15px;">Shko te Dyqani</a>
        </div>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>ID Porosia</th>
                    <th>Data</th>
                    <th>Produktet</th>
                    <th>Metoda</th>
                    <th>Totali</th>
                    <th>Statusi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($user_orders as $o): ?>
                <tr>
                    <td style="color:var(--gold);">#<?= (int)$o['id'] ?></td>
                    <td><?= $o['created_at'] ? date('d.m.Y H:i', strtotime($o['created_at'])) : 'N/A' ?></td>
                    <td><?= htmlspecialchars($o['produkt_emri'] ?? 'Produkt') ?> x<?= (int)$o['sasia'] ?></td>
                    <td><?= htmlspecialchars($o['metoda_pageses'] ?? 'Online') ?></td>
                    <td style="color:var(--gold);">€<?= number_format($o['cmimi_total'], 2) ?></td>
                    <td><span class="status-badge status-paid">Paguar</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php elseif ($activeSection === 'kontakt'): ?>
    <!-- ── KONTAKTI / DËRGIM EMAIL ───────────────────────────────────── -->
    <h2 class="section-title">
        <i class="fa fa-envelope" style="color:var(--gold)"></i>
        Na Kontaktoni
    </h2>

    <!-- Sukses pas dërgimit -->
    <div class="contact-success" id="contactSuccess">
        <span class="success-icon">✅</span>
        <h3>Mesazhi u dërgua me sukses!</h3>
        <p>Ekipi i KV Drita do t'ju kontaktojë sa më shpejt. Keni marrë kopje konfirmimi në emailin tuaj.</p>
        <a href="?s=kontakt" class="nav-btn" style="display:inline-block;">Dërgo mesazh tjetër</a>
    </div>

    <!-- Forma e kontaktit -->
    <div class="email-form-card" id="contactFormWrap">

        <div class="info-notice">
            <i class="fa fa-info-circle"></i>
            <span>Emaili dërgohet drejtpërdrejt te ekipi i KV Drita. Do të merrni kopje konfirmimi automatik në adresën tuaj.</span>
        </div>

        <!-- Emri + Email -->
        <div class="form-row-2">
            <div class="form-group">
                <label><i class="fa fa-user"></i> Emri juaj</label>
                <input type="text" id="cf_emri"
                       value="<?= htmlspecialchars($user['name']) ?>"
                       placeholder="Emri i plotë" required>
            </div>
            <div class="form-group">
                <label><i class="fa fa-envelope"></i> Emaili juaj</label>
                <input type="email" id="cf_email"
                       value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                       placeholder="email@shembull.com" required>
            </div>
        </div>

        <!-- Tema me tag-e të shpejta -->
        <div class="form-group">
            <label><i class="fa fa-tag"></i> Tema</label>
            <div class="subject-tags">
                <?php foreach (['Informacion', 'Ankesë', 'Tiketa', 'Bashkëpunim', 'Sponsorizim', 'Tjetër'] as $tag): ?>
                    <span class="stag" onclick="setEmailTag(this, '<?= $tag ?>')"><?= $tag ?></span>
                <?php endforeach; ?>
            </div>
            <input type="text" id="cf_tema" placeholder="Shkruani temën ose zgjidhni nga lart..." required>
        </div>

        <!-- Mesazhi -->
        <div class="form-group">
            <label><i class="fa fa-comment-dots"></i> Mesazhi</label>
            <textarea id="cf_mesazhi"
                      placeholder="Shkruani mesazhin tuaj këtu. Mundohuni të jeni sa më të qartë..." required></textarea>
            <div style="text-align:right;font-size:11px;color:#7a8fa8;margin-top:5px;">
                <span id="charCount">0</span> / 1000 karaktere
            </div>
        </div>

        <!-- Alert box per gabime -->
        <div id="emailAlert" style="display:none;padding:12px 16px;border-radius:10px;margin-bottom:1rem;font-size:13px;"></div>

        <!-- Footer: info + buton -->
        <div class="email-form-footer">
            <span class="secure-note">
                <i class="fa fa-lock"></i> I sigurt &nbsp;·&nbsp;
                <i class="fa fa-shield-alt"></i> PHPMailer
            </span>
            <button type="button" onclick="dergoPosta()" id="sendEmailBtn" class="btn-send-email">
                <i class="fa fa-paper-plane"></i> Dërgo Mesazhin
            </button>
        </div>

    </div><!-- /email-form-card -->
    <?php endif; ?>

</div><!-- /container -->

<!-- ══ JAVASCRIPT ═════════════════════════════════════════════════════════ -->
<script>
// ── PAYMENT MODAL ──────────────────────────────────────────────────────────
function openPaymentModal()  { document.getElementById('paymentModal').style.display = 'flex'; document.body.style.overflow = 'hidden'; }
function closePaymentModal() { document.getElementById('paymentModal').style.display = 'none'; document.body.style.overflow = 'auto'; }
function formatCardNumber(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 16);
    let out = '';
    for (let i = 0; i < v.length; i++) { if (i > 0 && i % 4 === 0) out += ' '; out += v[i]; }
    input.value = out;
}
function formatExpiry(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 4);
    if (v.length >= 2) v = v.substring(0, 2) + '/' + v.substring(2);
    input.value = v;
}
function processPayment(event) {
    event.preventDefault();
    const btn = document.getElementById('payButton');
    const spinner = document.getElementById('spinner');
    const processingText = document.getElementById('processingText');
    const buttonText = document.getElementById('buttonText');
    btn.disabled = true;
    if (spinner) spinner.style.display = 'inline-block';
    if (processingText) processingText.style.display = 'inline';
    if (buttonText) buttonText.style.display = 'none';
    const form = document.getElementById('paymentForm');
    setTimeout(() => form.submit(), 2000);
    return true;
}

// ── EMAIL CONTACT FORM ─────────────────────────────────────────────────────
function setEmailTag(el, val) {
    document.querySelectorAll('.stag').forEach(s => s.classList.remove('active'));
    el.classList.add('active');
    const inp = document.getElementById('cf_tema');
    if (inp) inp.value = val;
}

// Counter karakteresh
const msgArea = document.getElementById('cf_mesazhi');
const charCount = document.getElementById('charCount');
if (msgArea && charCount) {
    msgArea.addEventListener('input', function () {
        const len = this.value.length;
        charCount.textContent = len;
        charCount.style.color = len > 900 ? '#ff6b6b' : '#7a8fa8';
        if (len > 1000) this.value = this.value.substring(0, 1000);
    });
}

function showEmailAlert(msg, type) {
    const box = document.getElementById('emailAlert');
    if (!box) return;
    const colors = {
        error:   { bg: 'rgba(255,107,107,0.12)', border: 'rgba(255,107,107,0.3)', color: '#ff6b6b' },
        success: { bg: 'rgba(38,198,118,0.12)',  border: 'rgba(38,198,118,0.3)',  color: '#26c676' },
        info:    { bg: 'rgba(55,138,221,0.12)',   border: 'rgba(55,138,221,0.3)',  color: '#85b7eb' },
    };
    const c = colors[type] || colors.info;
    box.style.display    = 'block';
    box.style.background = c.bg;
    box.style.border     = '1px solid ' + c.border;
    box.style.color      = c.color;
    box.innerHTML        = msg;
}

function dergoPosta() {
    const btn      = document.getElementById('sendEmailBtn');
    const emri     = (document.getElementById('cf_emri')    || {}).value?.trim()  || '';
    const email    = (document.getElementById('cf_email')   || {}).value?.trim()  || '';
    const tema     = (document.getElementById('cf_tema')    || {}).value?.trim()  || '';
    const mesazhi  = (document.getElementById('cf_mesazhi') || {}).value?.trim()  || '';

    // Validim bazik
    if (!emri)    { showEmailAlert('⚠️ Ju lutem shkruani emrin tuaj!',            'error'); return; }
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
                  { showEmailAlert('⚠️ Adresa e emailit nuk është e vlefshme!',   'error'); return; }
    if (!tema)    { showEmailAlert('⚠️ Ju lutem shkruani ose zgjidhni temën!',     'error'); return; }
    if (mesazhi.length < 10)
                  { showEmailAlert('⚠️ Mesazhi duhet të ketë të paktën 10 karaktere!', 'error'); return; }

    // Loading state
    btn.disabled   = true;
    btn.innerHTML  = '<i class="fa fa-spinner fa-spin"></i> Duke dërguar...';
    document.getElementById('emailAlert').style.display = 'none';

    // Thirrja me objektin $.ajax
    $.ajax({
        url: 'send-email.php',
        type: 'POST',
        data: { emri, email, tema, mesazhi }, // jQuery i paketson vetë në x-www-form-urlencoded
        dataType: 'json', // E konverton automatikisht përgjigjen në objekt JS
        success: function(res) {
            btn.disabled  = false;
            btn.innerHTML = '<i class="fa fa-paper-plane"></i> Dërgo Mesazhin';

            if (res.success) {
                // Fshih formën, shfaq suksesin
                const wrap = document.getElementById('contactFormWrap');
                const succ = document.getElementById('contactSuccess');
                if (wrap) wrap.style.display = 'none';
                if (succ) succ.style.display = 'block';
            } else {
                showEmailAlert('❌ ' + (res.msg || 'Gabim gjatë dërgimit. Provoni përsëri.'), 'error');
            }
        },
        error: function() {
            btn.disabled  = false;
            btn.innerHTML = '<i class="fa fa-paper-plane"></i> Dërgo Mesazhin';
            showEmailAlert('❌ Gabim rrjeti. Kontrolloni lidhjen dhe provoni përsëri.', 'error');
        }
    });
}
</script>
</body>
</html>