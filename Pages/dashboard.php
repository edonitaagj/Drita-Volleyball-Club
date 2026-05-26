<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php'); exit();
}
require_once '../includes/config.php';

$msg = '';
$err = '';

// --- LOGJIKA REALE: APROVIMI I APLIKIMIT TË KAMPIT VIA AJAX ---
if (isset($_POST['ndrysho_status_kampi'])) {
    $id = (int)$_POST['kamp_id'];
    $statusi = isset($_POST['statusi']) ? $_POST['statusi'] : 'aprovuar';
    $statusetLejuara = ['ne_pritje', 'aprovuar', 'refuzuar'];

    if (!in_array($statusi, $statusetLejuara, true)) {
        $err = "Statusi nuk eshte valid.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE kampi_veror SET statusi=? WHERE id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'si', $statusi, $id);
            if (mysqli_stmt_execute($stmt)) {
                $msg = "Statusi i aplikimit u ndryshua me sukses.";
            } else {
                $err = "Nuk u ndryshua statusi: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $err = "Nuk u pergatit kerkesa per ndryshim statusi.";
        }
    }
}

// file upload per lojetar
function uploadFoto($file, $slug) {
    $allowed = ['jpg','jpeg','png','webp'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return ['ok'=>false,'msg'=>'Lloji i skedarit nuk lejohet (jpg,png,webp).'];
    if ($file['size'] > 2 * 1024 * 1024) return ['ok'=>false,'msg'=>'Foto maks 2MB.'];
    $dest = '../Images/' . $slug . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dest)) return ['ok'=>false,'msg'=>'Ngarkimi dështoi.'];
    return ['ok'=>true,'foto'=> $slug];
}

// crud lojtaret
if (isset($_POST['shto_lojtar'])) {
    try {
        $emri   = htmlspecialchars(trim($_POST['emri']));
        $mosha  = (int)$_POST['mosha'];
        $komb   = htmlspecialchars(trim($_POST['kombesia']));
        $poz    = $_POST['pozita'];
        $numri  = (int)$_POST['numri_fanelles'];
        $slug   = preg_replace('/\s+/', '', ucwords(strtolower($emri)));
        $foto   = $slug;

        if (!empty($_FILES['foto']['name'])) {
            $up = uploadFoto($_FILES['foto'], $slug);
            if (!$up['ok']) throw new Exception($up['msg']);
            $foto = $up['foto'];
        }

        $stmt = mysqli_prepare($conn,
            "INSERT INTO lojtaret (emri, mosha, kombesia, pozita, numri_fanelles, foto, slug) VALUES (?,?,?,?,?,?,?)"
        );
        mysqli_stmt_bind_param($stmt, 'sississ', $emri, $mosha, $komb, $poz, $numri, $foto, $slug);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $msg = "✅ Lojtari u shtua!";
    } catch (Exception $e) { $err = "❌ " . $e->getMessage(); }
}

if (isset($_POST['ndrysho_lojtar'])) {
    try {
        $id    = (int)$_POST['lojtar_id'];
        $emri  = htmlspecialchars(trim($_POST['emri']));
        $mosha = (int)$_POST['mosha'];
        $komb  = htmlspecialchars(trim($_POST['kombesia']));
        $poz   = $_POST['pozita'];
        $numri = (int)$_POST['numri_fanelles'];
        $slug  = preg_replace('/\s+/', '', ucwords(strtolower($emri)));
        $foto  = htmlspecialchars(trim($_POST['foto_old']));

        if (!empty($_FILES['foto']['name'])) {
            $up = uploadFoto($_FILES['foto'], $slug);
            if (!$up['ok']) throw new Exception($up['msg']);
            $foto = $up['foto'];
        }

        $stmt = mysqli_prepare($conn,
            "UPDATE lojtaret SET emri=?, mosha=?, kombesia=?, pozita=?, numri_fanelles=?, foto=?, slug=? WHERE id=?"
        );
        mysqli_stmt_bind_param($stmt, 'sississi', $emri, $mosha, $komb, $poz, $numri, $foto, $slug, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $msg = "✅ Lojtari u ndryshua!";
    } catch (Exception $e) { $err = "❌ " . $e->getMessage(); }
}

if (isset($_POST['fshi_lojtar'])) {
    $id   = (int)$_POST['id'];
    $stmt = mysqli_prepare($conn, "UPDATE lojtaret SET aktiv=0 WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo json_encode(['success'=>true]);
    exit();
}

// crud ndeshjet
if (isset($_POST['shto_ndeshje'])) {
    try {
        $sh  = htmlspecialchars(trim($_POST['ekipi_shtepi']));
        $my  = htmlspecialchars(trim($_POST['ekipi_mysafir']));
        $rez = ($_POST['rezultati'] !== '') ? htmlspecialchars(trim($_POST['rezultati'])) : '';
        $dat = $_POST['data_ndeshjes'];
        $ora = $_POST['ora'];
        $sal = htmlspecialchars(trim($_POST['salla']));
        $yll = htmlspecialchars(trim($_POST['ylli']));

        $s = [];
        for ($i = 1; $i <= 5; $i++) {
            $s["sh$i"] = ($_POST["set{$i}_shtepi"]  !== '') ? (int)$_POST["set{$i}_shtepi"]  : null;
            $s["my$i"] = ($_POST["set{$i}_mysafir"] !== '') ? (int)$_POST["set{$i}_mysafir"] : null;
        }

        $stmt = mysqli_prepare($conn,
            "INSERT INTO ndeshjet (ekipi_shtepi, ekipi_mysafir, rezultati, set1_shtepi, set1_mysafir,
             set2_shtepi, set2_mysafir, set3_shtepi, set3_mysafir, set4_shtepi, set4_mysafir,
             set5_shtepi, set5_mysafir, salla, data_ndeshjes, ora, ylli)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
        );
        mysqli_stmt_bind_param($stmt, 'sssiiiiiiiiiiisss',
            $sh, $my, $rez, 
            $s['sh1'], $s['my1'], $s['sh2'], $s['my2'],
            $s['sh3'], $s['my3'], $s['sh4'], $s['my4'], $s['sh5'], $s['my5'],
            $sal, $dat, $ora, $yll
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $msg = "✅ Ndeshja u shtua me sukses!";
    } catch (Exception $e) { $err = "❌ " . $e->getMessage(); }
}

if (isset($_POST['ndrysho_ndeshje'])) {
    try {
        $id   = (int)$_POST['ndeshje_id'];
        $sh   = htmlspecialchars(trim($_POST['ekipi_shtepi']));
        $my   = htmlspecialchars(trim($_POST['ekipi_mysafir']));
        $rez  = htmlspecialchars(trim($_POST['rezultati']));
        $dat  = $_POST['data_ndeshjes'];
        $ora  = $_POST['ora'];
        $sal  = htmlspecialchars(trim($_POST['salla']));
        $yll  = htmlspecialchars(trim($_POST['ylli']));

        $s = [];
        for ($i = 1; $i <= 5; $i++) {
            $s["sh$i"] = !empty($_POST["set{$i}_shtepi"])  ? (int)$_POST["set{$i}_shtepi"]  : null;
            $s["my$i"] = !empty($_POST["set{$i}_mysafir"]) ? (int)$_POST["set{$i}_mysafir"] : null;
        }

        $stmt = mysqli_prepare($conn,
            "UPDATE ndeshjet SET ekipi_shtepi=?, ekipi_mysafir=?, rezultati=?, set1_shtepi=?, set1_mysafir=?,
             set2_shtepi=?, set2_mysafir=?, set3_shtepi=?, set3_mysafir=?, set4_shtepi=?, set4_mysafir=?,
             set5_shtepi=?, set5_mysafir=?, salla=?, data_ndeshjes=?, ora=?, ylli=? WHERE id=?"
        );
        mysqli_stmt_bind_param($stmt,'sssiiiiiiiiiiisssi',
            $sh,$my,$rez,$s['sh1'],$s['my1'],$s['sh2'],$s['my2'],
            $s['sh3'],$s['my3'],$s['sh4'],$s['my4'],$s['sh5'],$s['my5'],
            $sal,$dat,$ora,$yll,$id
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $msg = "✅ Ndeshja u ndryshua!";
    } catch (Exception $e) { $err = "❌ " . $e->getMessage(); }
}

if (isset($_POST['fshi_ndeshje'])) {
    $id   = (int)$_POST['id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM ndeshjet WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    echo json_encode(['success'=>true]);
    exit();
}

// Merr të dhënat
$lojtaret = mysqli_query($conn, "SELECT * FROM lojtaret WHERE aktiv=1 ORDER BY numri_fanelles ASC");
$ndeshjet = mysqli_query($conn, "SELECT * FROM ndeshjet ORDER BY data_ndeshjes DESC LIMIT 20");
$kampi_aplikimet = mysqli_query($conn, "SELECT * FROM kampi_veror ORDER BY FIELD(statusi, 'ne_pritje', 'aprovuar', 'refuzuar'), created_at DESC");

// Statistika dashboard
$total_users   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM users WHERE role='fan'"))['c'];
$total_tiketa  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM tiketa"))['c'];
$total_blerje  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(cmimi_total),0) AS c FROM blerjet"))['c'];
$total_kampi   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM kampi_veror"))['c'];

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — KV Drita</title>
    <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="../Design/mainstyle.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body{background:#0a0a0a;color:#fff;font-family:'Inter',sans-serif;}
        .dash-wrap{max-width:1200px;margin:0 auto;padding:30px 20px;}
        .dash-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;border-bottom:2px solid #FFD700;padding-bottom:15px;}
        .dash-header h1{color:#FFD700;font-size:1.8rem;}
        .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:40px;}
        .stat-card{background:#111;border:1px solid #FFD700;border-radius:10px;padding:20px;text-align:center;}
        .stat-card .num{font-size:2.5rem;color:#FFD700;font-weight:bold;}
        .stat-card .lbl{color:#aaa;font-size:0.85rem;margin-top:5px;}
        .tabs{display:flex;gap:10px;margin-bottom:25px;flex-wrap:wrap;}
        .tab-btn{background:#222;color:#fff;border:1px solid #444;padding:10px 20px;border-radius:6px;cursor:pointer;transition:.2s;}
        .tab-btn.active{background:#FFD700;color:#000;font-weight:bold;}
        .tab-content{display:none;} .tab-content.active{display:block;}
        .form-box{background:#111;border:1px solid #333;border-radius:10px;padding:25px;margin-bottom:25px;}
        .form-box h3{color:#FFD700;margin-bottom:20px;}
        .fg{margin-bottom:15px;}
        .fg label{display:block;color:#aaa;font-size:0.85rem;margin-bottom:5px;}
        .fg input,.fg select,.fg textarea{width:100%;background:#1a1a1a;border:1px solid #333;color:#fff;padding:10px;border-radius:6px;font-size:0.95rem;}
        .fg input:focus,.fg select:focus{border-color:#FFD700;outline:none;}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:15px;}
        .btn-gold{background:#FFD700;color:#000;border:none;padding:12px 25px;border-radius:6px;font-weight:bold;cursor:pointer;font-size:1rem;}
        .btn-red{background:#dc3545;color:#fff;border:none;padding:6px 14px;border-radius:4px;cursor:pointer;font-size:0.85rem;}
        .btn-edit{background:#0d6efd;color:#fff;border:none;padding:6px 14px;border-radius:4px;cursor:pointer;font-size:0.85rem;}
        .btn-green{background:#28a745;color:#fff;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;font-size:0.85rem;font-weight:bold;}
        .btn-yellow{background:#ffc107;color:#000;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;font-size:0.85rem;font-weight:bold;}
        .actions-inline{display:flex;gap:6px;flex-wrap:wrap;}
        table{width:100%;border-collapse:collapse;}
        th{background:#1a1a1a;color:#FFD700;padding:12px;text-align:left;}
        td{padding:10px;border-bottom:1px solid #222;font-size:0.9rem;}
        tr:hover{background:#111;}
        .msg-ok{background:#d4edda;color:#155724;padding:12px;border-radius:6px;margin-bottom:20px;}
        .msg-err{background:#f8d7da;color:#721c24;padding:12px;border-radius:6px;margin-bottom:20px;}
        .badge{padding:3px 8px;border-radius:4px;font-size:0.75rem;font-weight:bold;}
        .badge-ok{background:#28a745;color:#fff;}
        .badge-warn{background:#ffc107;color:#000;}
        .badge-red{background:#dc3545;color:#fff;}
        .badge-gray{background:#444;color:#fff;}
        @media(max-width:768px){.stats-grid{grid-template-columns:1fr 1fr;}.form-row{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<div class="dash-wrap">
    <div class="dash-header">
        <h1>⚙️ Admin Dashboard — KV Drita</h1>
        <div>
            <span style="color:#aaa;margin-right:15px;">👤 <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
            <a href="logout.php" style="color:#FFD700;text-decoration:none;">🚪 Dil</a>
        </div>
    </div>

    <?php if($msg): ?><div class="msg-ok"><?= $msg ?></div><?php endif; ?>
    <?php if($err): ?><div class="msg-err"><?= $err ?></div><?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card"><div class="num"><?= $total_users ?></div><div class="lbl">👥 Fansat</div></div>
        <div class="stat-card"><div class="num"><?= $total_tiketa ?></div><div class="lbl">🎫 Tiketa</div></div>
        <div class="stat-card"><div class="num">€<?= number_format($total_blerje,0) ?></div><div class="lbl">🛒 Të Ardhura Shop</div></div>
        <div class="stat-card"><div class="num"><?= $total_kampi ?></div><div class="lbl">⛺ Aplikime Kamp</div></div>
    </div>

    <div class="tabs">
        <button class="tab-btn active" onclick="showTab('lojtaret', event)">⚽ Lojtarët</button>
        <button class="tab-btn" onclick="showTab('ndeshjet', event)">🏐 Ndeshjet</button>
        <button class="tab-btn" onclick="showTab('kampi', event)">⛺ Aplikimet Kamp</button>
        <button class="tab-btn" onclick="showTab('shto_l', event)">➕ Shto Lojtar</button>
        <button class="tab-btn" onclick="showTab('shto_n', event)">➕ Shto Ndeshje</button>
    </div>

    <div id="tab-lojtaret" class="tab-content active">
        <div class="form-box">
            <h3>Lista e Lojtarëve</h3>
            <table>
                <thead><tr><th>#</th><th>Emri</th><th>Pozita</th><th>Mosha</th><th>Kombësia</th><th>Fanella</th><th>Veprime</th></tr></thead>
                <tbody id="tbody-lojtaret">
                <?php while($l = mysqli_fetch_assoc($lojtaret)): ?>
                <tr id="row-l-<?= $l['id'] ?>">
                    <td><?= $l['id'] ?></td>
                    <td><?= htmlspecialchars($l['emri']) ?></td>
                    <td><span class="badge badge-ok"><?= htmlspecialchars($l['pozita']) ?></span></td>
                    <td><?= $l['mosha'] ?></td>
                    <td><?= htmlspecialchars($l['kombesia']) ?></td>
                    <td>#<?= $l['numri_fanelles'] ?></td>
                    <td>
                        <button class="btn-edit" onclick='plotesoBlankunLojtar(<?= $l['id'] ?>, <?= json_encode($l['emri']) ?>, <?= $l['mosha'] ?>, <?= json_encode($l['kombesia']) ?>, <?= json_encode($l['pozita']) ?>, <?= $l['numri_fanelles'] ?>, <?= json_encode($l['foto']) ?>)'>✏️ Ndrysho</button>
                        <button class="btn-red" onclick="fshiLojtar(<?= $l['id'] ?>)">🗑️ Fshi</button>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-ndeshjet" class="tab-content">
        <div class="form-box">
            <h3>Lista e Ndeshjeve</h3>
            <table>
                <thead><tr><th>Data</th><th>Ndeshja</th><th>Rezultati</th><th>Salla</th><th>Ylli</th><th>Veprime</th></tr></thead>
                <tbody id="tbody-ndeshjet">
                <?php while($n = mysqli_fetch_assoc($ndeshjet)): ?>
                <tr id="row-n-<?= $n['id'] ?>">
                    <td><?= date('d/m/Y', strtotime($n['data_ndeshjes'])) ?></td>
                    <td><?= htmlspecialchars($n['ekipi_shtepi']) ?> vs <?= htmlspecialchars($n['ekipi_mysafir']) ?></td>
                    <td><span class="badge badge-warn"><?= htmlspecialchars($n['rezultati']) ?></span></td>
                    <td><?= htmlspecialchars($n['salla']) ?></td>
                    <td><?= htmlspecialchars($n['ylli'] ?? '-') ?></td>
                    <td>
                        <button class="btn-edit" onclick='plotesoBlankunNdeshje(<?= $n['id'] ?>, <?= json_encode($n['ekipi_shtepi']) ?>, <?= json_encode($n['ekipi_mysafir']) ?>, <?= json_encode($n['rezultati']) ?>, <?= json_encode($n['data_ndeshjes']) ?>, <?= json_encode($n['ora']) ?>, <?= json_encode($n['salla']) ?>, <?= json_encode($n['ylli']) ?>, <?= json_encode($n['set1_shtepi'] ?? '') ?>, <?= json_encode($n['set1_mysafir'] ?? '') ?>, <?= json_encode($n['set2_shtepi'] ?? '') ?>, <?= json_encode($n['set2_mysafir'] ?? '') ?>, <?= json_encode($n['set3_shtepi'] ?? '') ?>, <?= json_encode($n['set3_mysafir'] ?? '') ?>, <?= json_encode($n['set4_shtepi'] ?? '') ?>, <?= json_encode($n['set4_mysafir'] ?? '') ?>, <?= json_encode($n['set5_shtepi'] ?? '') ?>, <?= json_encode($n['set5_mysafir'] ?? '') ?>)'>✏️ Ndrysho</button>
                        <button class="btn-red" onclick="fshiNdeshje(<?= $n['id'] ?>)">🗑️ Fshi</button>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-kampi" class="tab-content">
        <div class="form-box">
            <h3>Lista e Regjistrimeve në Kampin Veror</h3>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Emri i Plotë</th>
                        <th>Email</th>
                        <th>Telefoni</th>
                        <th>Datëlindja</th>
                        <th>Niveli</th>
                        <th>Statusi</th>
                        <th>Veprimi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($kampi_aplikimet) > 0): ?>
                    <?php while($ka = mysqli_fetch_assoc($kampi_aplikimet)): ?>
                    <tr>
                        <td><?= $ka['id'] ?></td>
                        <td><?= htmlspecialchars($ka['emri']) ?></td>
                        <td><?= htmlspecialchars($ka['email']) ?></td>
                        <td><?= htmlspecialchars($ka['telefon']) ?></td>
                        <td><?= date('d/m/Y', strtotime($ka['dob'])) ?></td>
                        <td><span class="badge badge-gray"><?= htmlspecialchars(ucfirst($ka['skill_level'])) ?></span></td>
                        
                        <td id="status-kampi-<?= $ka['id'] ?>">
                            <?php if(isset($ka['statusi']) && $ka['statusi'] === 'aprovuar'): ?>
                                <span class="badge badge-ok">I Aprovuar</span>
                            <?php elseif(isset($ka['statusi']) && $ka['statusi'] === 'refuzuar'): ?>
                                <span class="badge badge-red">I Refuzuar</span>
                            <?php else: ?>
                                <span class="badge badge-warn">Ne pritje</span>
                            <?php endif; ?>
                        </td>
                        
                        <td id="veprim-kampi-<?= $ka['id'] ?>">
                            <div class="actions-inline">
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="kamp_id" value="<?= $ka['id'] ?>">
                                    <input type="hidden" name="statusi" value="aprovuar">
                                    <button type="submit" name="ndrysho_status_kampi" class="btn-green">Aprovo</button>
                                </form>
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="kamp_id" value="<?= $ka['id'] ?>">
                                    <input type="hidden" name="statusi" value="refuzuar">
                                    <button type="submit" name="ndrysho_status_kampi" class="btn-red">Refuzo</button>
                                </form>
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="kamp_id" value="<?= $ka['id'] ?>">
                                    <input type="hidden" name="statusi" value="ne_pritje">
                                    <button type="submit" name="ndrysho_status_kampi" class="btn-yellow">Ne pritje</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center; color:#aaa;">Nuk ka asnjë aplikim deri më tani.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-shto_l" class="tab-content">
        <div class="form-box">
            <h3>➕ Shto / Ndrysho Lojtar</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="lojtar_id" id="lojtar_id" value="">
                <input type="hidden" name="foto_old"  id="foto_old"  value="">
                <div class="form-row">
                    <div class="fg"><label>Emri i Plotë</label><input type="text" name="emri" id="f_emri" required></div>
                    <div class="fg"><label>Mosha</label><input type="number" name="mosha" id="f_mosha" min="15" max="40" required></div>
                </div>
                <div class="form-row">
                    <div class="fg"><label>Kombësia</label><input type="text" name="kombesia" id="f_kombesia" required></div>
                    <div class="fg"><label>Numri i Fanellës</label><input type="number" name="numri_fanelles" id="f_numri" min="1" max="99" required></div>
                </div>
                <div class="fg"><label>Pozita</label>
                    <select name="pozita" id="f_pozita" required>
                        <option value="Opposite">Opposite</option>
                        <option value="Outside Hitter">Outside Hitter</option>
                        <option value="Middle Blocker">Middle Blocker</option>
                        <option value="Setter">Setter</option>
                        <option value="Libero">Libero</option>
                    </select>
                </div>
                <div class="fg">
                    <label>Foto (jpg/png/webp, maks 2MB)</label>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <button type="submit" name="shto_lojtar" id="btn_shto_l" class="btn-gold">➕ Shto Lojtar</button>
                <button type="submit" name="ndrysho_lojtar" id="btn_ndrysho_l" class="btn-gold" style="display:none;background:#0d6efd;">✏️ Ruaj Ndryshimet</button>
            </form>
        </div>
    </div>

    <div id="tab-shto_n" class="tab-content">
        <div class="form-box">
            <h3>➕ Shto Ndeshje</h3>
            <form method="POST">
                <input type="hidden" name="ndeshje_id" id="ndeshje_id" value="">
                <div class="form-row">
                    <div class="fg"><label>Ekipi Shtëpi</label><input type="text" name="ekipi_shtepi" id="n_ekipi_shtepi" placeholder="KV DRITA" required></div>
                    <div class="fg"><label>Ekipi Mysafir</label><input type="text" name="ekipi_mysafir" id="n_ekipi_mysafir" placeholder="KV PEJA" required></div>
                </div>
                <div class="form-row">
                    <div class="fg"><label>Rezultati (p.sh 3-1)</label><input type="text" name="rezultati" placeholder="3-1" ></div>
                    <div class="fg"><label>Ylli i Ndeshjes</label><input type="text" name="ylli" placeholder="Dilon Latifaj"></div>
                </div>
                <div class="form-row">
                    <div class="fg"><label>Data</label><input type="date" name="data_ndeshjes" required></div>
                    <div class="fg"><label>Ora</label><input type="time" name="ora" value="18:00"></div>
                </div>
                <div class="fg"><label>Salla</label><input type="text" name="salla" placeholder="Palestra Bashkim Selishta"></div>
                <p style="color:#FFD700;margin:15px 0 10px;">Setet (opsionale):</p>
                <?php for($i=1;$i<=5;$i++): ?>
                <div class="form-row">
                    <div class="fg"><label>Set <?= $i ?> — Shtëpi</label><input type="number" name="set<?= $i ?>_shtepi" min="0" max="35"></div>
                    <div class="fg"><label>Set <?= $i ?> — Mysafir</label><input type="number" name="set<?= $i ?>_mysafir" min="0" max="35"></div>
                </div>
                <?php endfor; ?>
                <button type="submit" name="shto_ndeshje" id="btn_shto_n" class="btn-gold">➕ Shto Ndeshje</button>
                <button type="submit" name="ndrysho_ndeshje" id="btn_ndrysho_n" class="btn-gold" style="display:none;background:#0d6efd;">✏️ Ruaj Ndryshimet</button>
            </form>
        </div>
    </div>
</div>

<script>
function showTab(name, event) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    if (event && event.target) event.target.classList.add('active');
}

// Ndryshon statusin e aplikimit te kampit direkt ne databaze.
function ndryshoStatusKampi(id, statusi) {
    const pyetja = statusi === 'aprovuar'
        ? 'A jeni i sigurt qe deshironi ta aprovoni kete aplikim?'
        : statusi === 'refuzuar'
            ? 'A jeni i sigurt qe deshironi ta refuzoni kete aplikim?'
            : 'A jeni i sigurt qe deshironi ta ktheni ne pritje?';

    if (!confirm(pyetja)) return;
    
    $.ajax({
        url: "dashboard.php",
        method: "POST",
        data: {
            ndrysho_status_kampi: 1,
            id: id,
            statusi: statusi
        },
        success: function(response) {
            if (response.success) {
                let badge = '<span class="badge badge-warn">Ne pritje</span>';
                if (statusi === 'aprovuar') badge = '<span class="badge badge-ok">I Aprovuar</span>';
                if (statusi === 'refuzuar') badge = '<span class="badge badge-red">I Refuzuar</span>';
                $('#status-kampi-' + id).html(badge);
            } else {
                alert('Ndodhi nje gabim gjate ndryshimit ne database.');
            }
        },
        error: function() {
            alert('Ndodhi nje gabim gjate lidhjes me serverin.');
        }
    });
}

function fshiLojtar(id) {
    if (!confirm('A jeni i sigurt që doni të fshini këtë lojtar?')) return;
    $.ajax({
        url: "dashboard.php",
        method: "POST",
        data: { fshi_lojtar: 1, id: id },
        success: function(response) {
            let data = JSON.parse(response);
            if (data.success) $('#row-l-' + id).remove();
        }
    });
}

function fshiNdeshje(id) {
    if (!confirm('A jeni i sigurt që doni të fshini këtë ndeshje?')) return;
    $.ajax({
        url: "dashboard.php",
        method: "POST",
        data: { fshi_ndeshje: 1, id: id },
        success: function(response) {
            let data = JSON.parse(response);
            if (data.success) $('#row-n-' + id).remove();
        }
    });
}

function plotesoBlankunLojtar(id, emri, mosha, komb, poz, numri, foto) {
    document.getElementById('lojtar_id').value = id;
    document.getElementById('foto_old').value  = foto;
    document.getElementById('f_emri').value    = emri;
    document.getElementById('f_mosha').value   = mosha;
    document.getElementById('f_kombesia').value= komb;
    document.getElementById('f_numri').value   = numri;
    document.getElementById('f_pozita').value  = poz;
    document.getElementById('btn_shto_l').style.display    = 'none';
    document.getElementById('btn_ndrysho_l').style.display = 'inline-block';
    
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-shto_l').classList.add('active');
    document.querySelectorAll('.tab-btn')[3].classList.add('active');
    window.scrollTo({top: 400, behavior:'smooth'});
}

function plotesoBlankunNdeshje(id, ekipi_shtepi, ekipi_mysafir, rezultati, data_ndeshjes, ora, salla, ylli,
                               set1_shtepi, set1_mysafir, set2_shtepi, set2_mysafir,
                               set3_shtepi, set3_mysafir, set4_shtepi, set4_mysafir,
                               set5_shtepi, set5_mysafir) {
    document.getElementById('ndeshje_id').value       = id;
    document.getElementById('n_ekipi_shtepi').value    = ekipi_shtepi;
    document.getElementById('n_ekipi_mysafir').value   = ekipi_mysafir;
    document.getElementsByName('rezultati')[0].value   = rezultati;
    document.getElementsByName('data_ndeshjes')[0].value = data_ndeshjes;
    document.getElementsByName('ora')[0].value         = ora;
    document.getElementsByName('salla')[0].value       = salla;
    document.getElementsByName('ylli')[0].value        = ylli;

    document.getElementsByName('set1_shtepi')[0].value = set1_shtepi !== null ? set1_shtepi : '';
    document.getElementsByName('set1_mysafir')[0].value = set1_mysafir !== null ? set1_mysafir : '';
    document.getElementsByName('set2_shtepi')[0].value = set2_shtepi !== null ? set2_shtepi : '';
    document.getElementsByName('set2_mysafir')[0].value = set2_mysafir !== null ? set2_mysafir : '';
    document.getElementsByName('set3_shtepi')[0].value = set3_shtepi !== null ? set3_shtepi : '';
    document.getElementsByName('set3_mysafir')[0].value = set3_mysafir !== null ? set3_mysafir : '';
    document.getElementsByName('set4_shtepi')[0].value = set4_shtepi !== null ? set4_shtepi : '';
    document.getElementsByName('set4_mysafir')[0].value = set4_mysafir !== null ? set4_mysafir : '';
    document.getElementsByName('set5_shtepi')[0].value = set5_shtepi !== null ? set5_shtepi : '';
    document.getElementsByName('set5_mysafir')[0].value = set5_mysafir !== null ? set5_mysafir : '';

    document.getElementById('btn_shto_n').style.display    = 'none';
    document.getElementById('btn_ndrysho_n').style.display = 'inline-block';
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-shto_n').classList.add('active');
    document.querySelectorAll('.tab-btn')[4].classList.add('active');
    window.scrollTo({top: 400, behavior:'smooth'});
}
</script>
</body>
</html>
