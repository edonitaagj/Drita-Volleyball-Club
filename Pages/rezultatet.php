<?php
$pageTitle = 'Rezultatet';
require_once '../includes/config.php';
require_once '../includes/header.php';

// Merr ndeshjet nga databaza
$result   = mysqli_query($conn, "SELECT * FROM ndeshjet  WHERE rezultati != '' ORDER BY data_ndeshjes DESC");
$ndeshjet = [];
while ($row = mysqli_fetch_assoc($result)) {
    $ndeshjet[] = $row;
}

// Tabela e renditjes — string keys duhet të ruhen, prandaj NUK e usort-im direkt
$ekipet = ['KV DRITA','KV SKËNDERBEU','KV PEJA','KV PRISHTINA','KV FERIZAJ','KV THERANDA','KV LUBOTENI','KV VËLLAZNIMI'];
$tabela = [];
foreach ($ekipet as $ek) {
    $tabela[$ek] = ['ndeshje'=>0,'fitore'=>0,'humbje'=>0,'pike'=>0];
}
foreach ($ndeshjet as $n) {
    if (empty($n['rezultati'])) continue;
    $parts = explode('-', $n['rezultati']);
    if (count($parts) < 2) continue;
    $gs = (int)$parts[0];
    $ga = (int)$parts[1];

    foreach ($ekipet as $ek) {
        $keyword = str_replace('KV ', '', $ek); // p.sh "DRITA"
        if (stripos($n['ekipi_shtepi'], $keyword) !== false) {
            $tabela[$ek]['ndeshje']++;
            if ($gs > $ga) { $tabela[$ek]['fitore']++; $tabela[$ek]['pike'] += 2; }
            else             $tabela[$ek]['humbje']++;
        }
        if (stripos($n['ekipi_mysafir'], $keyword) !== false) {
            $tabela[$ek]['ndeshje']++;
            if ($ga > $gs) { $tabela[$ek]['fitore']++; $tabela[$ek]['pike'] += 2; }
            else             $tabela[$ek]['humbje']++;
        }
    }
}

// Sorto sipas pikëve por RUAJ string keys me uasort
uasort($tabela, fn($a,$b) => $b['pike'] <=> $a['pike']);

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezultatet - KV Drita</title>
    <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../Design/rezultatet.css">
    <link rel="stylesheet" href="../Design/mainstyle.css">
</head>
<body>
    <section id="hero">
        <div class="parallax-bg"></div>
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <div class="hero-content">
                <h3 style="font-size:4rem;font-weight:700;">REZULTATET ZYRTARE</h3>
                <p style="font-size:1.5rem;margin-top:15px;color:#FFC107;">Sezoni 2024/2025</p>
            </div>
        </div>
    </section>

    <section class="klasaProd">
        <h2 class="tabelaNdeshjet">Renditja Tabelare</h2>
        <div style="max-width:500px;margin:0 auto 40px auto;">
            <input type="text" id="inputKerko" class="formulariTeDhenat" placeholder="Kërko ekipin..." onkeyup="kerkoGjithçka()">
        </div>
        <div class="tabela">
            <table class="tabela-rez">
                <thead>
                    <tr>
                        <th>Pozita</th><th>Klubi</th><th>Ndeshje</th><th>Fitore</th><th>Humbje</th><th>Pikë</th>
                    </tr>
                </thead>
                <tbody id="trupiTabeles">
                    <?php $poz = 1; foreach ($tabela as $ek => $stats): ?>
                    <tr <?= $ek === 'KV DRITA' ? 'class="ekipi-favorit"' : '' ?>>
                        <td><?= $poz++ ?></td>
                        <td><?= htmlspecialchars($ek) ?></td>
                        <td><?= $stats['ndeshje'] ?></td>
                        <td><?= $stats['fitore'] ?></td>
                        <td><?= $stats['humbje'] ?></td>
                        <td><?= $stats['pike'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="klasaProd">
        <h2 class="tabelaNdeshjet">Ndeshjet</h2>
        <div class="produktContainer">
            <?php foreach ($ndeshjet as $n):
                // Nderto string-un e seteve
                $setet = [];
                for ($i = 1; $i <= 5; $i++) {
                    $sh = $n["set{$i}_shtepi"];
                    $my = $n["set{$i}_mysafir"];
                    $setet[] = ($sh !== null && $my !== null) ? "$sh-$my" : '-';
                }
                $setStr = implode(', ', $setet);

                // Ora: hiq sekudat nëse vjen "18:00:00"
                $ora = substr($n['ora'], 0, 5);
            ?>
            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">
                        <?= htmlspecialchars($n['ekipi_shtepi']) ?> - <?= htmlspecialchars($n['ekipi_mysafir']) ?>
                    </h3>
                    <div class="cmimiProd"><?= htmlspecialchars($n['rezultati']) ?></div>
                    <button class="bliTani"
                        data-ekipet="<?= htmlspecialchars($n['ekipi_shtepi'] . ' - ' . $n['ekipi_mysafir']) ?>"
                        data-data="<?= htmlspecialchars(date('d M Y', strtotime($n['data_ndeshjes']))) ?>"
                        data-ora="<?= htmlspecialchars($ora) ?>"
                        data-salla="<?= htmlspecialchars($n['salla']) ?>"
                        data-ylli="<?= htmlspecialchars($n['ylli'] ?? 'N/A') ?>"
                        data-setet="<?= htmlspecialchars($setStr) ?>">Detajet</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="popUp" id="Nndeshja">
        <div class="popUp-permbajtje">
            <div class="mbyllPopUp" id="mbyllNdeshjen">&times;</div>
            <div class="popUp-detaje">
                <h2 id="mEkipet"></h2>
                <div class="info-grid">
                    <p><strong>Data:</strong> <span id="mData"></span></p>
                    <p><strong>Ora:</strong> <span id="mOra"></span></p>
                    <p><strong>Salla:</strong> <span id="mSalla"></span></p>
                    <p><strong>Ylli:</strong> <span id="mYlli"></span></p>
                </div>

                <div style="margin: 15px 0; padding: 12px; background: #f8f9fa; border-radius: 6px; border-left: 4px solid #007bff; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-cloud-sun" style="font-size: 1.4rem; color: #007bff;"></i>
                    <div>
                        <h4 style="margin: 0 0 2px 0; font-size: 0.95rem; color: #333; font-weight: 600;">Moti Aktual në Qytet (Web API)</h4>
                        <span id="mMoti" style="font-size: 0.9rem; font-weight: bold; color: #666;">Duke ngarkuar të dhënat...</span>
                    </div>
                </div>

                <h4>Rezultati sipas seteve:</h4>
                <table class="tabela-setet">
                    <thead>
                        <tr><th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th></tr>
                    </thead>
                    <tbody>
                        <tr><td id="s1"></td><td id="s2"></td><td id="s3"></td><td id="s4"></td><td id="s5"></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php require_once '../includes/footer.php'; ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../Functions/rezultatet.js"></script>
    <script src="../Functions/homepagejs.js"></script>
</body>
</html>