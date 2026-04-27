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
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KV Drita | Fan Zone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="../Design/fan-dashboard.css">
</head>
<body>

<!-- ── PAYMENT MODAL ───────────────────────────────────────── -->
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

            <div class="secure-badge">
                <i class="fa fa-shield-alt"></i>
                Të dhënat tuaja janë të koduara dhe të sigurta
            </div>
        </form>
    </div>
</div>

<!-- ── TOP BAR ────────────────────────────────────────────────── -->
<div class="adm-topbar">
    <div>
        <div class="adm-title">FAN<span>DASHBOARD</span></div>
        <div style="font-size:13px;color:#7a8fa8;">Sesioni i hapur që nga: <?= $_SESSION['kyqur_ne'] ?? date('Y-m-d H:i:s') ?></div>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <div class="adm-user">
            <div class="adm-av">A</div>
            <div>
                <div style="font-size:13px;font-weight:600;"><?= htmlspecialchars($_SESSION['user']['name']) ?></div>
                <div style="font-size:11px;color:var(--gold);">FAN</div>
            </div>
        </div>
        <a href="homepage.php" class="btn btn-o">🏠 Kryefaqja</a>
        <a href="logout.php"   class="btn btn-r">🚪 Dil</a>
    </div>
</div>

<div class="container">

    <!-- ── HEADER ──────────────────────────────────────────────── -->
    <header class="header">
        <div class="header-left">
            <h1>⚡ KV DRITA <span>FAN ZONE</span></h1>
            <p class="user-info">
                <?= htmlspecialchars($user['name']) ?> |
                <strong style="color:<?= $nivelet[$yjet]['ngjyra'] ?>"><?= $nivel ?></strong> |
                Anëtar që nga <?= $user['member_since'] ?? 'Janar 2024' ?>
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

    <!-- ── STATS ───────────────────────────────────────────────── -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🛍️</div>
            <div class="stat-value"><?= count($_SESSION['fan_porosite']) ?></div>
            <div class="stat-label">Blerje Gjithsej</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🎫</div>
            <div class="stat-value"><?= count($_SESSION['fan_tiketa']) ?></div>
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

    <!-- ── MESSAGES ────────────────────────────────────────────── -->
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

    <!-- ── NAVIGATION ──────────────────────────────────────────── -->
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
    </nav>

    <!-- ════════════════════════════════════════════════════════════
         DYQANI
    ════════════════════════════════════════════════════════════ -->
    <?php if ($activeSection === 'home' || $activeSection === ''): ?>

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
            <img src="../images/<?= $produkt['foto'] ?>.png"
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
                    <input type="hidden" name="action" value="shto_cart">
                    <input type="hidden" name="produkt_id" value="<?= $produkt['id'] ?>">
                    <button type="submit" class="btn-add-cart">
                        <i class="fa fa-cart-plus"></i> Shto në Shportë
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ════════════════════════════════════════════════════════════
         SHPORTA
    ════════════════════════════════════════════════════════════ -->
    <?php elseif ($activeSection === 'cart'): ?>

    <h2 class="section-title">
        <i class="fa fa-shopping-cart"></i>
        Shporta Juaj (<?= $cart_count ?> produkte)
    </h2>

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
                        <img src="../images/<?= $item['foto'] ?>.png"
                             class="cart-product-img"
                             alt="<?= htmlspecialchars($item['emri']) ?>"
                             onerror="this.src='<?= IMG_PLACEHOLDER_SMALL ?>'">
                    </td>
                    <td>€<?= number_format($item['cmimi_final'], 2) ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action"   value="perditeso_sasi">
                            <input type="hidden" name="cart_idx" value="<?= $idx ?>">
                            <input type="number" name="sasia_re" value="<?= $item['sasia'] ?>"
                                   min="1" max="10" class="qty-input" onchange="this.form.submit()">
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
                <span>Nëntotali:</span>
                <span>€<?= number_format($cart_total, 2) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:15px;color:var(--gold);">
                <span>Zbritja e Nivelit (<?= $zbritja ?>%):</span>
                <span>-€<?= number_format(
                    array_reduce($cart_items, fn($c, $i) => $c + (($i['cmimi_origjinal'] - $i['cmimi_final']) * $i['sasia']), 0),
                    2) ?></span>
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

            <form method="POST" style="margin-top:10px;">
                <input type="hidden" name="action" value="pastro_cart">
                <button type="submit" style="background:none;border:1px solid var(--danger);color:var(--danger);padding:10px 20px;border-radius:10px;cursor:pointer;width:100%;">
                    <i class="fa fa-trash"></i> Pastro Shportën
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- ════════════════════════════════════════════════════════════
         TIKETA
    ════════════════════════════════════════════════════════════ -->
    <?php elseif ($activeSection === 'tiketa'): ?>

    <h2 class="section-title">
        <i class="fa fa-ticket"></i> Tiketa të Disponueshme
    </h2>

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

    <?php if (!empty($_SESSION['fan_tiketa'])): ?>
    <h2 class="section-title" style="margin-top:30px;">
        <i class="fa fa-check-circle"></i> Tiketat e Mia
    </h2>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Kodi</th>
                <th>Ndeshja</th>
                <th>Data</th>
                <th>Ora</th>
                <th>Çmimi</th>
                <th>Statusi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['fan_tiketa'] as $tiketa): ?>
            <tr>
                <td style="color:var(--gold);"><?= htmlspecialchars($tiketa['kodi']) ?></td>
                <td><?= htmlspecialchars($tiketa['ndeshja']) ?></td>
                <td><?= $tiketa['data']   ?? 'N/A' ?></td>
                <td><?= $tiketa['ora']    ?? 'N/A' ?></td>
                <td>€<?= number_format($tiketa['cmimi'] ?? 0, 2) ?></td>
                <td><span class="status-badge status-reserved"><?= htmlspecialchars($tiketa['statusi']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <!-- ════════════════════════════════════════════════════════════
         POROSITË
    ════════════════════════════════════════════════════════════ -->
    <?php elseif ($activeSection === 'blerjet'): ?>

    <h2 class="section-title">
        <i class="fa fa-receipt"></i> Porositë e Mia
    </h2>

    <?php if (empty($_SESSION['fan_porosite'])): ?>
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
                    <th>Zbritja</th>
                    <th>Totali</th>
                    <th>Statusi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_reverse($_SESSION['fan_porosite']) as $porosi): ?>
                <tr>
                    <td style="color:var(--gold);"><?= htmlspecialchars($porosi['id']) ?></td>
                    <td><?= $porosi['data'] ?></td>
                    <td>
                        <?php foreach ($porosi['produkte'] as $prod): ?>
                            <div><?= htmlspecialchars($prod) ?></div>
                        <?php endforeach; ?>
                    </td>
                    <td>
                        <?php if (isset($porosi['metoda'])): ?>
                            <i class="fa fa-credit-card"></i> <?= $porosi['metoda'] ?>
                            <?php if (isset($porosi['kartela'])): ?>
                                <br><small style="color:#7a8fa8;"><?= $porosi['kartela'] ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            Online
                        <?php endif; ?>
                    </td>
                    <td><?= $porosi['zbritje_aplikuar'] ?? 'N/A' ?></td>
                    <td style="color:var(--gold);">€<?= number_format($porosi['total'], 2) ?></td>
                    <td><span class="status-badge status-paid"><?= htmlspecialchars($porosi['statusi']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php endif; ?>
</div><!-- /.container -->

<script>
function openPaymentModal() {
    document.getElementById('paymentModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    document.getElementById('paymentForm').reset();
    document.getElementById('buttonText').style.display    = 'inline';
    document.getElementById('spinner').style.display       = 'none';
    document.getElementById('processingText').style.display = 'none';
    document.getElementById('payButton').disabled          = false;
}

function formatCardNumber(input) {
    let value = input.value.replace(/\D/g, '').substring(0, 16);
    let out   = '';
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) out += ' ';
        out += value[i];
    }
    input.value = out;
}

function formatExpiry(input) {
    let value = input.value.replace(/\D/g, '').substring(0, 4);
    if (value.length >= 2) value = value.substring(0, 2) + '/' + value.substring(2);
    input.value = value;
}

function processPayment(event) {
    event.preventDefault();

    const form       = document.getElementById('paymentForm');
    const cardName   = form.querySelector('[name="emri_karteles"]').value.trim();
    const cardNumber = form.querySelector('[name="numri_karteles"]').value.replace(/\s+/g, '');
    const cardExpiry = form.querySelector('[name="data_skadimit"]').value.trim();
    const cardCvv    = form.querySelector('[name="cvv"]').value.trim();

    if (!cardName || cardName.length < 3) {
        alert('⚠️ Ju lutem shkruani emrin e saktë në kartelë!'); return false;
    }
    if (!cardNumber || cardNumber.length !== 16 || !/^\d+$/.test(cardNumber)) {
        alert('⚠️ Numri i kartelës duhet të ketë 16 shifra!\nAktualisht keni: ' + cardNumber.length + ' shifra'); return false;
    }
    if (!cardExpiry || !/^\d{2}\/\d{2}$/.test(cardExpiry)) {
        alert('⚠️ Data e skadimit duhet të jetë në formatin MM/YY!'); return false;
    }
    if (!cardCvv || cardCvv.length !== 3 || !/^\d+$/.test(cardCvv)) {
        alert('⚠️ CVV duhet të ketë 3 shifra!'); return false;
    }

    const payButton      = document.getElementById('payButton');
    const buttonText     = document.getElementById('buttonText');
    const spinner        = document.getElementById('spinner');
    const processingText = document.getElementById('processingText');

    payButton.disabled           = true;
    buttonText.style.display     = 'none';
    spinner.style.display        = 'inline-block';
    processingText.style.display = 'inline';

    setTimeout(() => form.submit(), 2000);
    return true;
}

// Mbylle modalin kur klikon jashtë
document.getElementById('paymentModal').addEventListener('click', function(e) {
    if (e.target === this) closePaymentModal();
});

document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide alertet (jo erroret)
    document.querySelectorAll('.alert:not(.alert-error)').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity    = '0';
            setTimeout(() => el.remove(), 500);
        }, 5000);
    });

    <?php if ($showPaymentModal): ?>
    openPaymentModal();
    <?php endif; ?>
});
</script>
</body>
</html> 