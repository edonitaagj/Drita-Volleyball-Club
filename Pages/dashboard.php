<?php
session_start();
require_once '../includes/auth.php';
require_once '../classes/Player.php';
require_once '../classes/Staff.php';
requireAdmin();

if (!isset($_SESSION['kyqur_ne'])) $_SESSION['kyqur_ne'] = date('Y-m-d H:i:s');

function yjet(int $n): string {
    $h = '';
    for ($i = 1; $i <= 5; $i++)
        $h .= "<span class='" . ($i <= $n ? 'star-on' : 'star-off') . "'>★</span>";
    return $h;
}

function rezBadge(string $rez): string {
    $fit = (explode('-', $rez)[0] ?? '') === '3';
    return "<span class='bdg " . ($fit ? 'bdg-g' : 'bdg-r') . "'>" . htmlspecialchars($rez) . "</span>";
}

$players = array_map(fn($d) => new Player(...$d), [
    ['Dilon Latifaj',   22, 'Kosovar', 'Opposite',       10, 'Dilon',   'Dilon'],
    ['Erind Qalaj',     24, 'Kosovar', 'Outside Hitter',  7, 'Erind',   'Erind'],
    ['Ermal Maliqi',    23, 'Kosovar', 'Setter',           4, 'Ermal',   'Ermal'],
    ['Erolind Kerqeli', 25, 'Kosovar', 'Middle Blocker',   9, 'Erolind', 'Erolind'],
    ['Mario Lugaj',     26, 'Shqiptar','Outside Hitter',   6, 'Mario',   'Mario'],
    ['Carlos Berrios',  29, 'Spanjoll','Opposite',         2, 'Carlos',  'Carlos'],
]);

$statsLojtare = [
    'Dilon Latifaj'   => ['pike'=>87,  'ase'=>12, 'bllokime'=>8,  'ndeshje'=>14],
    'Erind Qalaj'     => ['pike'=>102, 'ase'=>8,  'bllokime'=>5,  'ndeshje'=>16],
    'Ermal Maliqi'    => ['pike'=>23,  'ase'=>94, 'bllokime'=>3,  'ndeshje'=>16],
    'Erolind Kerqeli' => ['pike'=>54,  'ase'=>7,  'bllokime'=>38, 'ndeshje'=>15],
    'Mario Lugaj'     => ['pike'=>91,  'ase'=>11, 'bllokime'=>7,  'ndeshje'=>14],
    'Carlos Berrios'  => ['pike'=>118, 'ase'=>5,  'bllokime'=>14, 'ndeshje'=>16],
];

$rezultatet_baze = [
    ['home'=>'KV DRITA',    'away'=>'KV PEJA',      'rezultat'=>'3-1','data'=>'15.01.2025','vendos'=>'Gjilan'],
    ['home'=>'KV DRITA',    'away'=>'KV FERIZAJ',   'rezultat'=>'3-0','data'=>'08.01.2025','vendos'=>'Gjilan'],
    ['home'=>'KV SKËND.',   'away'=>'KV DRITA',     'rezultat'=>'2-3','data'=>'22.12.2024','vendos'=>'Skënderaj'],
    ['home'=>'KV DRITA',    'away'=>'KV PRISHTINA', 'rezultat'=>'3-2','data'=>'15.12.2024','vendos'=>'Gjilan'],
    ['home'=>'KV VLLAZNIMI','away'=>'KV DRITA',     'rezultat'=>'1-3','data'=>'01.12.2024','vendos'=>'Shkodër'],
];

$fans_list = [
    ['id'=>1,'emri'=>'Arton Fazliu',   'email'=>'arton@fan.com', 'nivel'=>'Super Fan',    'yjet'=>3,'xp'=>740, 'tiketa'=>5, 'blerjete'=>3],
    ['id'=>2,'emri'=>'Blerta Morina',  'email'=>'blerta@fan.com','nivel'=>'Fan Aktiv',     'yjet'=>1,'xp'=>210, 'tiketa'=>2, 'blerjete'=>1],
    ['id'=>3,'emri'=>'Gent Berisha',   'email'=>'gent@fan.com',  'nivel'=>'Fan VIP',       'yjet'=>5,'xp'=>4200,'tiketa'=>18,'blerjete'=>9],
    ['id'=>4,'emri'=>'Vjosa Hyseni',   'email'=>'vjosa@fan.com', 'nivel'=>'Fan i Ri',      'yjet'=>0,'xp'=>80,  'tiketa'=>1, 'blerjete'=>0],
    ['id'=>5,'emri'=>'Lendita Rexhepi','email'=>'len@fan.com',   'nivel'=>'Fan Legjendar', 'yjet'=>4,'xp'=>2100,'tiketa'=>11,'blerjete'=>6],
];

$tiketa_list = [
    ['kodi'=>'KVD-20250120-A1B2','fan'=>'Arton Fazliu', 'ndeshja'=>'KV Drita vs KV Peja',   'data'=>'20.01.2025','statusi'=>'paguar',   'cmimi'=>'€10.20'],
    ['kodi'=>'KVD-20250108-C3D4','fan'=>'Gent Berisha', 'ndeshja'=>'KV Drita vs KV Ferizaj','data'=>'08.01.2025','statusi'=>'përdorur', 'cmimi'=>'€7.50'],
    ['kodi'=>'KVD-20250115-E5F6','fan'=>'Blerta Morina','ndeshja'=>'KV Drita vs Prishtina', 'data'=>'15.01.2025','statusi'=>'rezervuar','cmimi'=>'€9.50'],
    ['kodi'=>'KVD-20250201-G7H8','fan'=>'Lendita R.',   'ndeshja'=>'KV Drita vs KV Peja',   'data'=>'01.02.2025','statusi'=>'paguar',   'cmimi'=>'€8.00'],
    ['kodi'=>'KVD-20250210-I9J0','fan'=>'Vjosa Hyseni', 'ndeshja'=>'KV Drita vs Prishtina', 'data'=>'10.02.2025','statusi'=>'anuluar',  'cmimi'=>'€10.00'],
];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($_POST['action'] ?? '') {

        case 'add_player':
            $n  = trim($_POST['new_name'] ?? '');
            $p  = trim($_POST['new_pos']  ?? '');
            $nr = (int)($_POST['new_nr']  ?? 0);
            if ($n && $p && $nr > 0) {
                $_SESSION['players_added'][] = ['emri'=>$n,'pozita'=>$p,'nr'=>$nr,'shtuar'=>date('d.m.Y')];
                $msg = "✅ Lojtari '$n' u shtua!";
            } else {
                $msg = "❌ Plotëso të gjitha fushat.";
            }
            break;

        case 'edit_player':
            $idx = (int)$_POST['edit_idx'];
            if (isset($_SESSION['players_added'][$idx])) {
                $_SESSION['players_added'][$idx]['emri']   = trim($_POST['edit_name'] ?? '');
                $_SESSION['players_added'][$idx]['pozita'] = trim($_POST['edit_pos']  ?? '');
                $msg = "✅ Lojtari u përditësua!";
            }
            break;

        case 'delete_player':
            $idx = (int)$_POST['del_idx'];
            if (isset($_SESSION['players_added'][$idx])) {
                $dn = $_SESSION['players_added'][$idx]['emri'];
                array_splice($_SESSION['players_added'], $idx, 1);
                $msg = "🗑 Lojtari '$dn' u fshi!";
            }
            break;

        case 'add_result':
            $rh = trim($_POST['r_home'] ?? '');
            $ra = trim($_POST['r_away'] ?? '');
            $rr = trim($_POST['r_rez']  ?? '');
            $rd = trim($_POST['r_data'] ?? date('d.m.Y'));
            if (!preg_match('/^\d-\d$/', $rr)) {
                $msg = "❌ Rezultati duhet të jetë X-X (p.sh 3-1)";
            } elseif ($rh && $ra) {
                $_SESSION['results_added'][] = ['home'=>$rh,'away'=>$ra,'rezultat'=>$rr,'data'=>$rd,'vendos'=>'Gjilan'];
                $msg = "✅ Rezultati '$rh vs $ra: $rr' u shtua!";
            }
            break;

        case 'delete_result':
            $idx = (int)$_POST['del_rez_idx'];
            if (isset($_SESSION['results_added'][$idx])) {
                array_splice($_SESSION['results_added'], $idx, 1);
                $msg = "🗑 Rezultati u fshi!";
            }
            break;

        case 'update_ticket':
            $_SESSION['tiketa_updates'][trim($_POST['tiket_kodi'] ?? '')] = trim($_POST['tiket_stat'] ?? '');
            $msg = "✅ Statusi u ndryshua!";
            break;

        case 'clear_session':
            unset($_SESSION['players_added'], $_SESSION['results_added'], $_SESSION['tiketa_updates']);
            $msg = "♻ Session u pastrua!";
            break;
    }
}

$sessionPlayers = $_SESSION['players_added'] ?? [];
$sessionResults = array_merge($_SESSION['results_added'] ?? [], $rezultatet_baze);
$tiketaUpdates  = $_SESSION['tiketa_updates'] ?? [];

$total_fitore  = count(array_filter($rezultatet_baze, fn($r) => str_starts_with($r['rezultat'], '3')));
$total_humbje  = count($rezultatet_baze) - $total_fitore;
$total_pike    = array_sum(array_column(array_values($statsLojtare), 'pike'));
$total_lojtare = count($players) + count($sessionPlayers);
$pct_fitore    = ($total_fitore + $total_humbje) > 0
                 ? round($total_fitore / ($total_fitore + $total_humbje) * 100) : 0;

usort($players, fn($a, $b) => $a->getJerseyNumber() - $b->getJerseyNumber());


$statsArr = [];
foreach ($statsLojtare as $n => $s) $statsArr[] = ['emri' => $n] + $s;
usort($statsArr, fn($a, $b) => $b['pike'] <=> $a['pike']);
$maxPike = max(array_column($statsArr, 'pike'));

//listimi i fansave sipas nivelit
$sipasNivelit = [];
foreach ($fans_list as $f) $sipasNivelit[$f['nivel']][] = $f;

$sipas_pozites = [];
foreach ($players as $p) $sipas_pozites[$p->getPosition()][] = $p->getName();
foreach ($sessionPlayers as $sp) $sipas_pozites[$sp['pozita']][] = $sp['emri'] . ' 🆕';

$all_statuses = [];
foreach ($tiketa_list as $tk) {
    $s = $tiketaUpdates[$tk['kodi']] ?? $tk['statusi'];
    $all_statuses[$s] = ($all_statuses[$s] ?? 0) + 1;
}

$pozita_ngjyrat = [
    'Opposite'       => '#ff9f43', 'Outside Hitter' => '#1e6fc5',
    'Middle Blocker' => '#26c676', 'Setter'         => '#FFD700',
    'Libero'         => '#a29bfe',
];

$activeTab = $_GET['tab'] ?? 'overview';
$tabs = ['overview'=>'📊 Pasqyrë','players'=>'👥 Lojtarët','results'=>'🏐 Rezultatet',
         'tickets'=>'🎟 Tiketa','fans'=>'⭐ Fansat','stats'=>'📈 Statistika'];
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — KV Drita</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Design/mainstyle.css">
    <link rel="stylesheet" href="../Design/dashboard.css">
</head>
<body>

<?php require_once '../includes/header.php'; ?>
<div style="height:90px"></div>

<div class="adm-wrap">

    <div class="adm-topbar">
        <div>
            <div class="adm-title">⚙ ADMIN <span>DASHBOARD</span></div>
            <div style="font-size:13px;color:var(--mu)">Sesioni i hapur që nga: <?= $_SESSION['kyqur_ne'] ?></div>
        </div>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <div class="adm-user">
                <div class="adm-av"><?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?></div>
                <div>
                    <div style="font-size:13px;font-weight:600"><?= htmlspecialchars($_SESSION['user']['name']) ?></div>
                    <div style="font-size:11px;color:var(--gold)">Administrator</div>
                </div>
            </div>
            <a href="homepage.php" class="btn btn-o">🏠 Kryefaqja</a>
            <a href="logout.php"   class="btn btn-r">🚪 Dil</a>
        </div>
    </div>

    <div class="tabs-nav">
        <?php foreach ($tabs as $key => $label): ?>
            <button class="tn <?= $activeTab===$key ? 'act':'' ?>"
                    onclick="showTab('<?= $key ?>')"><?= $label ?></button>
        <?php endforeach; ?>
    </div>

    <?php if ($msg): ?>
        <div class="alert <?= str_starts_with($msg,'✅') ? 'a-ok':'a-er' ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>


    <div class="stats-row">
        <?php foreach ([
            ['👥', 'Lojtarë',    $total_lojtare,      '+'.count($sessionPlayers).' të rinj'],
            ['🏆', 'Fitore',     $total_fitore,        "$total_humbje humbje"],
            ['🎟', 'Tiketa',     count($tiketa_list),  'Këtë sezon'],
            ['⭐', 'Fansat',     count($fans_list),    'Aktivë'],
            ['⚡', 'Pikë totale',$total_pike,          'Ekipi'],
        ] as [$ico, $lbl, $num, $sub]): ?>
            <div class="sc">
                <div class="sc-icon"><?= $ico ?></div>
                <div class="sc-num"><?= $num ?></div>
                <div class="sc-lbl"><?= $lbl ?></div>
                <div class="sc-sub"><?= $sub ?></div>
            </div>
        <?php endforeach; ?>
    </div>


    <div id="tab-overview" class="tp <?= $activeTab==='overview' ? 'active':'' ?>">
        <div class="pg2">

            <div class="panel">
                <div class="panel-h">🏐 Ndeshjet e fundit</div>
                <table class="tbl">
                    <thead><tr><th>Ndeshja</th><th>Rez.</th><th>Data</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice($sessionResults, 0, 5) as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['home']) ?> vs <?= htmlspecialchars($r['away']) ?></td>
                            <td><?= rezBadge($r['rezultat']) ?></td>
                            <td style="color:var(--mu)"><?= htmlspecialchars($r['data']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="panel-h">🥇 Top Lojtarë (pikë)</div>
                <?php foreach (array_slice($statsArr, 0, 6) as $ls): ?>
                    <div class="bar-wrap">
                        <div class="bar-lbl"><?= htmlspecialchars($ls['emri']) ?></div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:<?= round($ls['pike']/$maxPike*100) ?>%"></div>
                        </div>
                        <div class="bar-val"><?= $ls['pike'] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="panel">
                <div class="panel-h">⭐ Fansat sipas nivelit</div>
                <table class="tbl">
                    <thead><tr><th>Niveli</th><th>Fansat</th><th>Yjet</th></tr></thead>
                    <tbody>
                    <?php foreach (['Fan VIP','Fan Legjendar','Super Fan','Fan Aktiv','Fan i Ri'] as $niv):
                        if (!isset($sipasNivelit[$niv])) continue; ?>
                        <tr>
                            <td style="color:var(--gold)"><?= $niv ?></td>
                            <td><?= count($sipasNivelit[$niv]) ?></td>
                            <td><?= yjet($sipasNivelit[$niv][0]['yjet']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel">
                <div class="panel-h">💾 Të dhënat e session</div>
                <div style="font-size:12px;color:var(--mu);margin-bottom:10px">Ndryshimet pa databazë:</div>
                <?php if (empty($sessionPlayers) && empty($_SESSION['results_added'] ?? [])): ?>
                    <div style="color:var(--mu);text-align:center;padding:16px;font-size:13px">Asnjë ndryshim ende.</div>
                <?php else: ?>
                    <?php foreach ($sessionPlayers as $sp): ?>
                        <div class="session-item">
                            <span>👤 <?= htmlspecialchars($sp['emri']) ?> — <?= htmlspecialchars($sp['pozita']) ?></span>
                            <span class="si-badge">LOJTAR I RI</span>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach ($_SESSION['results_added'] ?? [] as $sr): ?>
                        <div class="session-item">
                            <span>🏐 <?= htmlspecialchars($sr['home']) ?> vs <?= htmlspecialchars($sr['away']) ?>: <?= $sr['rezultat'] ?></span>
                            <span class="si-badge">REZULTAT I RI</span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <form method="POST" style="margin-top:12px">
                    <input type="hidden" name="action" value="clear_session">
                    <button type="submit" class="btn btn-r btn-sm">♻ Pastro session</button>
                </form>
            </div>

        </div>
    </div>

                    <!--menaxhimi i lojetareve  -->
    <div id="tab-players" class="tp <?= $activeTab==='players' ? 'active':'' ?>">
        <div class="pg2">

            <div class="panel">
                <div class="panel-h">➕ Shto Lojtar të Ri</div>
                <form method="POST">
                    <input type="hidden" name="action" value="add_player">
                    <div class="fg"><label>Emri i plotë</label>
                        <input type="text" name="new_name" placeholder="p.sh. Arlind Berisha"></div>
                    <div class="fg"><label>Numri i fanellës</label>
                        <input type="number" name="new_nr" min="1" max="99" placeholder="p.sh. 11"></div>
                    <div class="fg"><label>Pozita</label>
                        <select name="new_pos">
                            <option value="">Zgjidhni pozitën...</option>
                            <?php foreach (['Opposite','Outside Hitter','Middle Blocker','Setter','Libero'] as $poz): ?>
                                <option><?= $poz ?></option>
                            <?php endforeach; ?>
                        </select></div>
                    <button type="submit" class="btn btn-g btn-full">➕ Shto Lojtar</button>
                </form>
            </div>

            <div class="panel">
                <div class="panel-h">👥 Skuadra Aktuale</div>
                <div style="overflow-x:auto">
                    <table class="tbl">
                        <thead><tr><th>#</th><th>Emri</th><th>Pozita</th><th>Kombësia</th><th>Mosha</th></tr></thead>
                        <tbody>
                        <?php foreach ($players as $p): ?>
                            <tr>
                                <td><span class="bdg bdg-y"><?= $p->getJerseyNumber() ?></span></td>
                                <td style="font-weight:600"><?= htmlspecialchars($p->getName()) ?></td>
                                <td><span class="bdg bdg-b"><?= htmlspecialchars($p->getPosition()) ?></span></td>
                                <td style="color:var(--mu)"><?= htmlspecialchars($p->getNationality()) ?></td>
                                <td style="color:var(--mu)"><?= $p->getAge() ?> vj</td>
                            </tr>
                        <?php endforeach; ?>
                        <?php foreach ($sessionPlayers as $idx => $sp): ?>
                            <tr style="background:rgba(38,198,118,.03)">
                                <td><span class="bdg bdg-g">#<?= htmlspecialchars($sp['nr'] ?? '?') ?></span></td>
                                <td style="font-weight:600;color:var(--gr)"><?= htmlspecialchars($sp['emri']) ?></td>
                                <td><span class="bdg bdg-b"><?= htmlspecialchars($sp['pozita']) ?></span></td>
                                <td colspan="2">
                                    <span class="bdg bdg-g" style="font-size:9px">SESSION</span>
                                    <form method="POST" style="display:inline;margin-left:6px">
                                        <input type="hidden" name="action" value="delete_player">
                                        <input type="hidden" name="del_idx" value="<?= $idx ?>">
                                        <button type="submit" class="btn btn-r btn-sm">🗑</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- rezultate ══ -->
    <div id="tab-results" class="tp <?= $activeTab==='results' ? 'active':'' ?>">
        <div class="pg2">

            <div class="panel">
                <div class="panel-h">📊 Shto Rezultat</div>
                <form method="POST">
                    <input type="hidden" name="action" value="add_result">
                    <div class="fg"><label>Ekipi i shtëpisë</label>
                        <input type="text" name="r_home" value="KV DRITA"></div>
                    <div class="fg"><label>Ekipi mysafir</label>
                        <input type="text" name="r_away" placeholder="p.sh. KV PEJA"></div>
                    <div class="fg"><label>Rezultati (format: 3-1)</label>
                        <input type="text" name="r_rez" placeholder="3-1"></div>
                    <div class="fg"><label>Data</label>
                        <input type="text" name="r_data" value="<?= date('d.m.Y') ?>"></div>
                    <button type="submit" class="btn btn-g btn-full">📊 Shto Rezultat</button>
                </form>
                <div style="margin-top:12px;padding:10px;background:rgba(255,255,255,.03);border-radius:8px;font-size:12px;color:var(--mu)">
                    ℹ Format: <strong style="color:var(--gold)">X-X</strong> — validohet me RegEx server-side.
                </div>
            </div>

            <div class="panel">
                <div class="panel-h">🏐 Të gjitha ndeshjet</div>
                <div style="overflow-x:auto">
                    <table class="tbl">
                        <thead><tr><th>Shtëpia</th><th>Mysafiri</th><th>Rez.</th><th>Data</th><th>Vendi</th><th>Fshi</th></tr></thead>
                        <tbody>
                        <?php foreach ($_SESSION['results_added'] ?? [] as $idx => $r): ?>
                            <tr style="background:rgba(38,198,118,.03)">
                                <td style="font-weight:600"><?= htmlspecialchars($r['home']) ?></td>
                                <td><?= htmlspecialchars($r['away']) ?></td>
                                <td><?= rezBadge($r['rezultat']) ?></td>
                                <td style="color:var(--mu)"><?= htmlspecialchars($r['data']) ?></td>
                                <td style="color:var(--mu)"><?= htmlspecialchars($r['vendos'] ?? '') ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="delete_result">
                                        <input type="hidden" name="del_rez_idx" value="<?= $idx ?>">
                                        <button type="submit" class="btn btn-r btn-sm">🗑</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php foreach ($rezultatet_baze as $r): ?>
                            <tr>
                                <td style="font-weight:600"><?= htmlspecialchars($r['home']) ?></td>
                                <td><?= htmlspecialchars($r['away']) ?></td>
                                <td><?= rezBadge($r['rezultat']) ?></td>
                                <td style="color:var(--mu)"><?= htmlspecialchars($r['data']) ?></td>
                                <td style="color:var(--mu)"><?= htmlspecialchars($r['vendos'] ?? '') ?></td>
                                <td><span style="color:var(--mu)">–</span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!--tiketa-->
    <div id="tab-tickets" class="tp <?= $activeTab==='tickets' ? 'active':'' ?>">
        <div class="panel">
            <div class="panel-h">🎟 Menaxhimi i Tiketave</div>
            <div style="overflow-x:auto">
                <table class="tbl">
                    <thead><tr><th>Kodi</th><th>Fan</th><th>Ndeshja</th><th>Data</th><th>Çmimi</th><th>Statusi</th><th>Ndrysho</th></tr></thead>
                    <tbody>
                    <?php foreach ($tiketa_list as $tk):
                        $curStat = $tiketaUpdates[$tk['kodi']] ?? $tk['statusi'];
                        $cls = match($curStat) {
                            'paguar'=>'bdg-g','rezervuar'=>'bdg-b','përdorur'=>'bdg-m','anuluar'=>'bdg-r',default=>'bdg-m'
                        }; ?>
                        <tr>
                            <td style="font-family:monospace;font-size:12px;color:var(--gold)"><?= htmlspecialchars($tk['kodi']) ?></td>
                            <td style="font-weight:600"><?= htmlspecialchars($tk['fan']) ?></td>
                            <td style="color:var(--mu);font-size:12px"><?= htmlspecialchars($tk['ndeshja']) ?></td>
                            <td style="color:var(--mu)"><?= htmlspecialchars($tk['data']) ?></td>
                            <td style="color:var(--gold);font-weight:600"><?= htmlspecialchars($tk['cmimi']) ?></td>
                            <td><span class="bdg <?= $cls ?>"><?= htmlspecialchars($curStat) ?></span></td>
                            <td>
                                <form method="POST" style="display:flex;gap:5px;align-items:center">
                                    <input type="hidden" name="action" value="update_ticket">
                                    <input type="hidden" name="tiket_kodi" value="<?= htmlspecialchars($tk['kodi']) ?>">
                                    <select name="tiket_stat" style="padding:4px 8px;border-radius:6px;background:#0c2040;border:1px solid rgba(255,215,0,.2);color:var(--wh);font-size:12px;outline:none">
                                        <?php foreach (['rezervuar'=>'Rezervuar','paguar'=>'Paguar','përdorur'=>'Përdorur','anuluar'=>'Anuluar'] as $v => $l): ?>
                                            <option value="<?= $v ?>" <?= $curStat===$v?'selected':'' ?>><?= $l ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-p btn-sm">✓</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;padding-top:18px;border-top:1px solid var(--brd)">
                <?php foreach ($all_statuses as $stat => $cnt): ?>
                    <div style="text-align:center">
                        <div style="font-family:'Bebas Neue',cursive;font-size:24px;color:var(--gold)"><?= $cnt ?></div>
                        <div style="font-size:11px;color:var(--mu);text-transform:uppercase;letter-spacing:1px"><?= $stat ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!--fansa -->
    <div id="tab-fans" class="tp <?= $activeTab==='fans' ? 'active':'' ?>">
        <div class="panel">
            <div class="panel-h">⭐ Lista e Fansave</div>
            <div style="overflow-x:auto">
                <table class="tbl">
                    <thead><tr><th>ID</th><th>Emri</th><th>Email</th><th>Niveli</th><th>Yjet</th><th>XP</th><th>Tiketa</th><th>Blerje</th></tr></thead>
                    <tbody>
                    <?php foreach ($fans_list as $f): ?>
                        <tr>
                            <td style="color:var(--mu)">#<?= $f['id'] ?></td>
                            <td style="font-weight:600"><?= htmlspecialchars($f['emri']) ?></td>
                            <td style="color:var(--mu);font-size:12px"><?= htmlspecialchars($f['email']) ?></td>
                            <td><span class="bdg bdg-y"><?= htmlspecialchars($f['nivel']) ?></span></td>
                            <td style="font-size:12px"><?= yjet($f['yjet']) ?></td>
                            <td style="color:var(--gold);font-weight:600"><?= number_format($f['xp']) ?></td>
                            <td style="color:var(--mu)"><?= $f['tiketa'] ?></td>
                            <td style="color:var(--mu)"><?= $f['blerjete'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- statistika-->
    <div id="tab-stats" class="tp <?= $activeTab==='stats' ? 'active':'' ?>">
        <div class="pg2">

            <div class="panel">
                <div class="panel-h">📈 Statistika Lojtarëve</div>
                <div style="overflow-x:auto">
                    <table class="tbl">
                        <thead><tr><th>Lojtari</th><th>Pikë</th><th>Ase</th><th>Bllok.</th><th>Ndeshje</th></tr></thead>
                        <tbody>
                        <?php foreach ($statsArr as $i => $s): ?>
                            <tr>
                                <td>
                                    <?php if ($i===0) echo "<span class='bdg bdg-y' style='margin-right:4px'>🥇</span>"; ?>
                                    <?php if ($i===1) echo "<span class='bdg bdg-b' style='margin-right:4px'>🥈</span>"; ?>
                                    <span style="font-weight:600"><?= htmlspecialchars($s['emri']) ?></span>
                                </td>
                                <td style="color:var(--gold);font-weight:600"><?= $s['pike'] ?></td>
                                <td style="color:var(--mu)"><?= $s['ase'] ?></td>
                                <td style="color:var(--mu)"><?= $s['bllokime'] ?></td>
                                <td style="color:var(--mu)"><?= $s['ndeshje'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-h">📊 Statistika të Sezonit</div>
                <?php foreach ([
                    ['Fitore',     $total_fitore, count($rezultatet_baze), '#26c676'],
                    ['Humbje',     $total_humbje, count($rezultatet_baze), '#ff4757'],
                    ['Pikë totale',$total_pike,   500,                     '#FFD700'],
                ] as [$lbl, $val, $max, $clr]): ?>
                    <div style="margin-bottom:16px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:5px">
                            <span style="font-size:13px"><?= $lbl ?></span>
                            <span style="font-size:13px;font-weight:600;color:<?= $clr ?>"><?= $val ?></span>
                        </div>
                        <div style="height:7px;background:rgba(255,255,255,.06);border-radius:20px;overflow:hidden">
                            <div style="height:100%;width:<?= min(100,round($val/$max*100)) ?>%;background:<?= $clr ?>;border-radius:20px"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div style="margin-top:18px;padding:14px;background:rgba(255,215,0,.05);border-radius:10px;text-align:center">
                    <div style="font-family:'Bebas Neue',cursive;font-size:40px;color:var(--gold)"><?= $pct_fitore ?>%</div>
                    <div style="font-size:12px;color:var(--mu);letter-spacing:1px;text-transform:uppercase">% e fitores</div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-h">🗂 Lojtarët sipas Pozitës</div>
                <?php foreach ($sipas_pozites as $poz => $names): ?>
                    <div style="margin-bottom:12px;padding:10px;background:rgba(255,255,255,.03);border-radius:8px">
                        <div style="font-size:12px;font-weight:600;color:<?= $pozita_ngjyrat[$poz] ?? 'var(--mu)' ?>;margin-bottom:6px">
                            <?= htmlspecialchars($poz) ?> (<?= count($names) ?>)
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:5px">
                            <?php foreach ($names as $n): ?>
                                <span style="font-size:11px;background:rgba(255,255,255,.05);padding:2px 8px;border-radius:12px;color:var(--wh)">
                                    <?= htmlspecialchars($n) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

</div>

<script>
function showTab(t) {
    document.querySelectorAll('.tp').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tn').forEach(b => b.classList.remove('act'));
    document.getElementById('tab-' + t)?.classList.add('active');
    event.currentTarget.classList.add('act');
    location.hash = t;
}
window.addEventListener('load', () => {
    const h = location.hash.slice(1);
    const valid = <?= json_encode(array_keys($tabs)) ?>;
    if (valid.includes(h)) {
        document.querySelectorAll('.tp').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tn').forEach(b => b.classList.remove('act'));
        document.getElementById('tab-' + h)?.classList.add('active');
        document.querySelector(`.tn[onclick="showTab('${h}')"]`)?.classList.add('act');
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>