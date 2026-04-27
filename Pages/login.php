<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: ' . ($role === 'admin' ? 'dashboard.php' : 'fan-dashboard.php'));
    exit();
}



$users = [
    'admin' => ['password' => 'admin123', 'role' => 'admin', 'name' => 'Administratori'],
    'fan'   => ['password' => 'fan123',   'role' => 'fan',   'name' => 'Arton Fazliu',   'yjet' => 3, 'xp' => 740,  'nivel' => 'Super Fan'],
    'fan2'  => ['password' => 'fan456',   'role' => 'fan',   'name' => 'Blerta Morina',  'yjet' => 1, 'xp' => 210,  'nivel' => 'Fan Aktiv'],
];

$error       = '';
$tab         = 'login';
$reg_errors  = [];
$reg_success = '';

// ── LOGIN ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $error = 'Username i pavlefshëm! Vetëm shkronja, numra dhe _, 3-20 karaktere.';
    } elseif (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['user']     = array_merge(['username' => $username], $users[$username]);
        $_SESSION['kyqur_ne'] = date('Y-m-d H:i:s');
        if (!isset($_SESSION['bonuset'])) $_SESSION['bonuset'] = 0;
        setcookie('last_username', $username, time() + 7 * 24 * 3600, '/');
        $dest = $users[$username]['role'] === 'admin' ? 'dashboard.php' : 'fan-dashboard.php';
        header("Location: $dest"); exit();
    } else {
        $error = 'Username ose fjalëkalim i gabuar!';
    }
}

// ── REGISTER (simulim) ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_register'])) {
    $tab = 'register';
    $r_emri    = trim($_POST['r_emri']     ?? '');
    $r_email   = trim($_POST['r_email']    ?? '');
    $r_user    = trim($_POST['r_username'] ?? '');
    $r_pass    = trim($_POST['r_pass']     ?? '');
    $r_telefon = trim($_POST['r_telefon']  ?? '');

    if (!preg_match('/^[\w.\-]+@[\w.\-]+\.\w{2,}$/', $r_email))
        $reg_errors[] = 'Email-i është i pavlefshëm.';
    if (!preg_match('/^\+3834[0-9]{7,8}$/', $r_telefon))
        $reg_errors[] = 'Numri duhet të fillojë me +3836... (p.sh +38344123456)';
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $r_user))
        $reg_errors[] = 'Username: vetëm shkronja/numra/_, 3-20 karaktere.';
    if (!preg_match('/^(?=.*\d).{6,}$/', $r_pass))
        $reg_errors[] = 'Fjalëkalimi: min 6 karaktere dhe të paktën 1 numër.';
    if (!preg_match('/^[A-Za-zÀ-ž\s]{2,50}$/u', $r_emri))
        $reg_errors[] = 'Emri i pavlefshëm (vetëm shkronja, 2-50 karaktere).';

    if (empty($reg_errors)) {
        $reg_success = "Llogaria u krijua me sukses! Mirë se erdhe, $r_emri. Tani mund të hysh.";
        $tab = 'login';
    }
}

$lastUser = $_COOKIE['last_username'] ?? '';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyrje — KV Drita</title>
<link rel="icon" type="image/png" href="../images/logo-drita.png">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../Design/login.css">
</head>
<body>
<div class="bg-grid"></div>
<div class="deco deco1"></div>
<div class="deco deco2"></div>

<div class="wrap">
  <div class="brand">
    <div class="brand-logo">
      <div class="lc">KVD</div>
      <div><div class="bn">KV Drita</div><div class="bs">Gjilan · Kosovë</div></div>
    </div>
    <div class="brand-h">Fan<br><span>Zone</span><br>Portal</div>
    <p class="brand-p">Hyr dhe gëzo privilegjet ekskluzive — tiketa me zbritje, dyqan, statistika dhe shumë më tepër.</p>
    <div class="stats">
      <div><div class="st-n">14+</div><div class="st-l">Sezone</div></div>
      <div><div class="st-n">3×</div><div class="st-l">Kampionë</div></div>
      <div><div class="st-n">5K+</div><div class="st-l">Fansat</div></div>
    </div>
    <div class="stars-deco">
      <?php for($i=0;$i<5;$i++) echo "<span class='sd'>★</span>"; ?>
      <span style="font-size:12px;color:var(--muted);margin-left:8px;">Klubi #1 i Kosovës</span>
    </div>
  </div>

  <div class="card">
    <div class="tabs">
      <button class="tb <?= $tab==='login' ? 'active':'' ?>" onclick="showT('login')">🔐 Hyrje</button>
      <button class="tb <?= $tab==='register' ? 'active':'' ?>" onclick="showT('register')">✨ Regjistrohu</button>
    </div>

    <!-- LOGIN -->
    <div id="pl" style="display:<?= $tab==='login'?'block':'none' ?>">
      <h2 style="font-family:'Bebas Neue',cursive;font-size:26px;letter-spacing:2px;margin-bottom:3px;">Mirë se erdhe!</h2>
      <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">Kyçu për të vazhduar</p>
      <?php if($lastUser): ?>
        <div class="alert ai">🍪 Herën e fundit: <strong><?= htmlspecialchars($lastUser) ?></strong></div>
      <?php endif; ?>
      <?php if($error): ?><div class="alert ae">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>
      <?php if($reg_success): ?><div class="alert ao">✅ <?= htmlspecialchars($reg_success) ?></div><?php endif; ?>
      <form method="POST">
        <input type="hidden" name="action_login" value="1">
        <div class="fg"><label>Username</label>
          <input type="text" name="username" value="<?= htmlspecialchars($lastUser) ?>" placeholder="p.sh. fan" autocomplete="username"></div>
        <div class="fg"><label>Fjalëkalimi</label>
          <input type="password" name="password" placeholder="••••••••" autocomplete="current-password"></div>
        <button type="submit" class="btn-s">🔐 HYR</button>
      </form>
      <div class="cbox">
        <div class="ct">Llogaritë e testimit</div>
        <div class="cg">
          <div class="ci"><div class="cr">⚙ ADMIN</div><div class="cv">admin / admin123</div></div>
          <div class="ci"><div class="cr">⭐ FAN</div><div class="cv">fan / fan123</div></div>
        </div>
      </div>
    </div>

    <!-- REGISTER -->
    <div id="pr" style="display:<?= $tab==='register'?'block':'none' ?>">
      <h2 style="font-family:'Bebas Neue',cursive;font-size:26px;letter-spacing:2px;margin-bottom:3px;">Regjistrohu</h2>
      <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">Krijo llogarinë tënde falas</p>
      <?php if(!empty($reg_errors)): ?>
        <div class="alert ae"><?php foreach($reg_errors as $e) echo "<div>❌ ".htmlspecialchars($e)."</div>"; ?></div>
      <?php endif; ?>
      <form method="POST">
        <input type="hidden" name="action_register" value="1">
        <div class="fg"><label>Emri i plotë</label>
          <input type="text" name="r_emri" value="<?= htmlspecialchars($_POST['r_emri']??'') ?>" placeholder="Arton Fazliu"></div>
        <div class="fg"><label>Email</label>
          <input type="text" name="r_email" value="<?= htmlspecialchars($_POST['r_email']??'') ?>" placeholder="emri@shembull.com"></div>
        <div class="fg"><label>Telefoni (kosovar)</label>
          <input type="text" name="r_telefon" value="<?= htmlspecialchars($_POST['r_telefon']??'') ?>" placeholder="+38344123456"></div>
        <div class="fg"><label>Username</label>
          <input type="text" name="r_username" value="<?= htmlspecialchars($_POST['r_username']??'') ?>" placeholder="arton_fan"></div>
        <div class="fg"><label>Fjalëkalimi (min 6 + 1 numër)</label>
          <input type="password" name="r_pass" placeholder="••••••••"></div>
        <button type="submit" class="btn-s">🚀 KRIJO LLOGARINË</button>
      </form>
    </div>
  </div>
</div>

<script>
function showT(t){
  document.getElementById('pl').style.display = t==='login' ? 'block':'none';
  document.getElementById('pr').style.display = t==='register' ? 'block':'none';
  document.querySelectorAll('.tb').forEach((b,i)=>b.classList.toggle('active',(i===0&&t==='login')||(i===1&&t==='register')));
}
</script>
</body>
</html>