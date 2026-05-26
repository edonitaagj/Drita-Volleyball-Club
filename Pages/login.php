<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';

// Nëse është tashmë i kyçur, ridrejto
if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: ' . ($role === 'admin' ? 'dashboard.php' : 'fan-dashboard.php'));
    exit();
}

$error        = '';
$tab         = 'login';
$reg_errors  = [];
$reg_success = '';

$ch_error    = '';
$ch_success  = '';

// ── LOGIN ─────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $error = 'Username i pavlefshëm! Vetëm shkronja, numra dhe _, 3-20 karaktere.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'name'     => $user['emri'],
                'email'    => $user['email'],
                'role'     => $user['role'],
                'nivel'    => $user['nivel'],
                'xp'       => $user['xp'],
                'yjet'     => $user['yjet'],
            ];
            $_SESSION['kyqur_ne'] = date('Y-m-d H:i:s');
            if (!isset($_SESSION['bonuset'])) $_SESSION['bonuset'] = 0;
            setcookie('last_username', $username, time() + 7 * 24 * 3600, '/');
            $dest = $user['role'] === 'admin' ? 'dashboard.php' : 'fan-dashboard.php';
            header("Location: $dest");
            exit();
        } else {
            $error = 'Username ose fjalëkalim i gabuar!';
        }
    }
}

// ── REGISTER ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_register'])) {
    $tab       = 'register';
    $r_emri    = trim($_POST['r_emri']     ?? '');
    $r_email   = trim($_POST['r_email']    ?? '');
    $r_user    = trim($_POST['r_username'] ?? '');
    $r_pass    = trim($_POST['r_pass']     ?? '');
    $r_telefon = trim($_POST['r_telefon']  ?? '');

    // Validim me RegEx
    if (!preg_match('/^[\w.\-]+@[\w.\-]+\.\w{2,}$/', $r_email))
        $reg_errors[] = 'Email-i është i pavlefshëm.';
    if (!preg_match('/^\+3834[0-9]{7,8}$/', $r_telefon))
        $reg_errors[] = 'Numri duhet të fillojë me +3834... (p.sh +38344123456)';
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $r_user))
        $reg_errors[] = 'Username: vetëm shkronja/numra/_, 3-20 karaktere.';
    if (!preg_match('/^(?=.*\d).{6,}$/', $r_pass))
        $reg_errors[] = 'Fjalëkalimi: min 6 karaktere dhe të paktën 1 numër.';
    if (!preg_match('/^[A-Za-zÀ-ž\s]{2,50}$/u', $r_emri))
        $reg_errors[] = 'Emri i pavlefshëm (vetëm shkronja, 2-50 karaktere).';

    // Kontrollo nëse username/email ekziston
    if (empty($reg_errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, 'ss', $r_user, $r_email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $reg_errors[] = 'Ky username ose email ekziston tashmë.';
        }
        mysqli_stmt_close($stmt);
    }

    if (empty($reg_errors)) {
        $hash = password_hash($r_pass, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, emri, email, telefon, role) VALUES (?, ?, ?, ?, ?, 'fan')");
        mysqli_stmt_bind_param($stmt, 'sssss', $r_user, $hash, $r_emri, $r_email, $r_telefon);
        try {
            mysqli_stmt_execute($stmt);
            $reg_success = "Llogaria u krijua me sukses! Mirë se erdhe, $r_emri. Tani mund të hysh.";
            $tab = 'login';
        } catch (Exception $e) {
            $reg_errors[] = 'Gabim gjatë regjistrimit. Provo sërish.';
        }
        mysqli_stmt_close($stmt);
    }
}

// ── CHANGE PASSWORD ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_change_password'])) {
    $ch_user = trim($_POST['ch_username'] ?? '');
    $ch_mail = trim($_POST['ch_email']    ?? '');
    $ch_pass = trim($_POST['ch_new_pass'] ?? '');

    if (empty($ch_user) || empty($ch_mail) || empty($ch_pass)) {
        $ch_error = 'Të gjitha fushat janë të detyrueshme!';
    } elseif (!preg_match('/^(?=.*\d).{6,}$/', $ch_pass)) {
        $ch_error = 'Fjalëkalimi i ri duhet të ketë min 6 karaktere dhe të paktën 1 numër.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? AND email = ?");
        mysqli_stmt_bind_param($stmt, 'ss', $ch_user, $ch_mail);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user) {
            $new_hash = password_hash($ch_pass, PASSWORD_DEFAULT);
            $update_stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($update_stmt, 'si', $new_hash, $user['id']);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $ch_success = 'Fjalëkalimi u ndryshua me sukses! Tani mund të kyçeni.';
            } else {
                $ch_error = 'Ndodhi një gabim, provo përsëri.';
            }
            mysqli_stmt_close($update_stmt);
        } else {
            $ch_error = 'Kombinimi Username dhe Email nuk ekziston në sistem!';
        }
    }
}

$lastUser = $_COOKIE['last_username'] ?? '';
mysqli_close($conn);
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
<style>
.link-harruar {
    display: block;
    text-align: right;
    margin-top: -10px;
    margin-bottom: 20px;
    font-size: 13px;
    color: #007bff;
    text-decoration: none;
    cursor: pointer;
}
.link-harruar:hover { text-decoration: underline; }
.modal-ch {
    display: none; position: fixed; z-index: 1000; left: 0; top: 0; 
    width: 100%; height: 100%; background-color: rgba(0,0,0,0.6);
    align-items: center; justify-content: center; backdrop-filter: blur(4px);
}
.modal-content-ch {
    background: #ffffff; padding: 30px; border-radius: 12px; 
    width: 100%; max-width: 400px; position: relative; box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}
.mbyll-modal {
    position: absolute; right: 20px; top: 15px; font-size: 24px; 
    cursor: pointer; color: #666; font-weight: bold;
}
.mbyll-modal:hover { color: #000; }
</style>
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
  </div>

  <div class="card">
    <div class="tabs">
      <button class="tb <?= $tab==='login' ? 'active':'' ?>" onclick="showT('login')">🔐 Hyrje</button>
      <button class="tb <?= $tab==='register' ? 'active':'' ?>" onclick="showT('register')">✨ Regjistrohu</button>
    </div>

    <div id="pl" style="display:<?= $tab==='login'?'block':'none' ?>">
      <h2 style="font-family:'Bebas Neue',cursive;font-size:26px;letter-spacing:2px;margin-bottom:3px;">Mirë se erdhe!</h2>
      <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">Kyçu për të vazhduar</p>
      
      <?php if($lastUser): ?>
        <div class="alert ai">🍪 Herën e fundit: <strong><?= htmlspecialchars($lastUser) ?></strong></div>
      <?php endif; ?>
      <?php if($error): ?><div class="alert ae">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>
      <?php if($reg_success): ?><div class="alert ao">✅ <?= htmlspecialchars($reg_success) ?></div><?php endif; ?>
      <?php if($ch_success): ?><div class="alert ao">✅ <?= htmlspecialchars($ch_success) ?></div><?php endif; ?>
      <?php if($ch_error): ?><div class="alert ae">❌ <?= htmlspecialchars($ch_error) ?></div><?php endif; ?>
      
      <form method="POST">
        <input type="hidden" name="action_login" value="1">
        <div class="fg"><label>Username</label>
          <input type="text" name="username" value="<?= htmlspecialchars($lastUser) ?>" placeholder="p.sh. fan" autocomplete="username"></div>
        <div class="fg"><label>Fjalëkalimi</label>
          <input type="password" name="password" placeholder="••••••••" autocomplete="current-password"></div>
        
        <span class="link-harruar" onclick="hapModalin()">Ndrysho fjalëkalimin?</span>
        
        <button type="submit" class="btn-s">🔐 HYR</button>
      </form>
    </div>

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

<div id="modalPassword" class="modal-ch">
    <div class="modal-content-ch">
        <span class="mbyll-modal" onclick="mbyllModalin()">&times;</span>
        <h2 style="font-family:'Bebas Neue',cursive; font-size:28px; letter-spacing:1px; margin-bottom:5px; color:#222222; text-transform: uppercase;">Ndrysho Fjalëkalimin</h2>
        <p style="font-size:13px; color:#666666; margin-bottom:25px;">Verifiko llogarinë tënde për të vendosur fjalëkalimin e ri</p>
        
        <form method="POST">
            <input type="hidden" name="action_change_password" value="1">
            
            <div class="fg" style="margin-bottom: 15px; text-align: left;">
                <label style="color:#444444; font-weight:600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 5px;">Username</label>
                <input type="text" name="ch_username" placeholder="Username yt" required 
                       style="width:100%; padding:12px; border:1px solid #cccccc; border-radius:8px; background: #fafafa; color: #111111 !important; font-size:14px; box-sizing: border-box;">
            </div>
            
            <div class="fg" style="margin-bottom: 15px; text-align: left;">
                <label style="color:#444444; font-weight:600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 5px;">Email i llogarisë</label>
                <input type="email" name="ch_email" placeholder="emri@shembull.com" required 
                       style="width:100%; padding:12px; border:1px solid #cccccc; border-radius:8px; background: #fafafa; color: #111111 !important; font-size:14px; box-sizing: border-box;">
            </div>
            
            <div class="fg" style="margin-bottom: 25px; text-align: left;">
                <label style="color:#444444; font-weight:600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 5px;">Fjalëkalimi i Ri (min 6 + 1 numër)</label>
                <input type="password" name="ch_new_pass" placeholder="••••••••" required 
                       style="width:100%; padding:12px; border:1px solid #cccccc; border-radius:8px; background: #fafafa; color: #111111 !important; font-size:14px; box-sizing: border-box;">
            </div>
            
            <button type="submit" class="btn-s" style="background:#007bff; color:#ffffff; border:none; width:100%; padding:14px; border-radius:8px; font-weight:bold; font-size:15px; cursor:pointer; text-transform: uppercase; letter-spacing: 0.5px; transition: background 0.2s;">PËRDITËSO FJALËKALIMIN</button>
        </form>
    </div>
</div>

<script>
function showT(t){
  document.getElementById('pl').style.display = t==='login' ? 'block':'none';
  document.getElementById('pr').style.display = t==='register' ? 'block':'none';
  document.querySelectorAll('.tb').forEach((b,i)=>b.classList.toggle('active',(i===0&&t==='login')||(i===1&&t==='register')));
}

function hapModalin() {
    document.getElementById('modalPassword').style.display = 'flex';
}
function mbyllModalin() {
    document.getElementById('modalPassword').style.display = 'none';
}

window.onclick = function(event) {
    let modal = document.getElementById('modalPassword');
    if (event.target === modal) {
        modal.style.display = "none";
    }
}
</script>
</body>
</html>