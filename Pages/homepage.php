<?php
$pageTitle = 'Kryefaqja';
$extraCss  = ['homepage.css'];
$extraJs   = ['homepagejs.js'];
require_once '../includes/header.php';

// ===== LOGJIKA PHP =====

// Variabla globale
$club_name    = 'KV Drita';
$founded_year = 1951;

// Statistikat - associative array
$stats = [
    'NDESHJE TË FITUARA'    => ['numri' => 11, 'ikona' => 'fa-futbol'],
    'KAMPIONATE TË FITUARA' => ['numri' => 3,  'ikona' => 'fa-trophy'],
    'KUPA TË KOSOVËS'       => ['numri' => 9,  'ikona' => 'fa-medal'],
];

// Ndeshja e fundit - multidimensional array
$ndeshja = [
    'home'      => 'KV DRITA',
    'away'      => 'KV FERIZAJI',
    'home_logo' => '../images/logo-drita.png',
    'away_logo' => '../images/ferizaj-logo.png',
    'setet'     => [
        ['home' => 25, 'away' => 18],
        ['home' => 22, 'away' => 25],
        ['home' => 25, 'away' => 20],
        ['home' => 25, 'away' => 23],
    ],
];

// Kalkulim automatik
$home_sete = 0; $away_sete = 0;
foreach ($ndeshja['setet'] as $set) {
    if ($set['home'] > $set['away']) $home_sete++;
    else $away_sete++;
}

// Abonimi - validim email me RegEx
$abonim_msg = '';
$abonim_err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['abonim_email'])) {
    $email = trim($_POST['abonim_email']);
    if (!preg_match('/^[\w\.\-]+@[\w\.\-]+\.\w{2,}$/', $email)) {
        $abonim_err = "❌ Email i pavlefshëm!";
    } else {
        setcookie('abonim_email', $email, time() + 30 * 24 * 3600, '/');
        $_SESSION['abonim'] = $email;
        $abonim_msg = "✅ U abonuat me sukses!";
    }
}
$saved_email = $_COOKIE['abonim_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KV Drita - Projekti</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    <link rel="stylesheet" href="../Design/mainstyle.css"> <link rel="stylesheet" href="../Design/homepage.css">  </head>
<body>
    <section class="videoja">
        <video class="video-background" autoplay muted loop playsinline>
            <source src="../images/DRITAvideo.mp4" type="video/mp4">
            Your browser does not support the video.
        </video>

        <div class="tekst-video">
            <h1>PËR DRITËN KAMPION</h1> 
            <br>
            <p>Mirësevini në uebfaqën e Klubit Volejbollistik Drita ku ju mund të informoheni me më të rejat e klubit.</p>
        </div>
    </section>

   

    <div class="grid"> 
        <div class="div1">
            <button class="img-button">
            <a href="">
            <img src="../images/volleyball.jpg" alt="Foto Drita 1">
            </a>
            </button>
        </div> 
        <div class="div2">
            <button class="img-button">
            <a href="">
            <img src="../images/uclathrow.jpg" title="kv drita" alt="Foto Drita 2">
            </a>
            </button>
        </div>
        <div class="div3">
            <div class="inner-grid">
                <!-- ABONIMI - zëvendëso div-in e abonimit -->
<div class="drita3">
    <h3>Abonimi</h3>
    <?php if ($abonim_msg): ?>
        <p style="color:#4CAF50;font-weight:bold"><?= $abonim_msg ?></p>
    <?php elseif ($abonim_err): ?>
        <p style="color:red"><?= $abonim_err ?></p>
    <?php endif; ?>
    <?php if (isset($_SESSION['abonim'])): ?>
        <p style="color:#FFD700">✅ Abonuar: <?= htmlspecialchars($_SESSION['abonim']) ?></p>
    <?php else: ?>
        <form method="POST">
            <input type="text" name="abonim_email"
                   placeholder="Informohuni të parët"
                   class="email-input"
                   value="<?= htmlspecialchars($saved_email) ?>">
            <button class="btn-bashkohu" type="submit">Bashkohu</button>
        </form>
    <?php endif; ?>
</div>
                <img src="../images/drita2.jpeg" alt="Foto Drita 4">
            </div>
        </div>
    </div>
     <section class="ndeshja">
        <div class="ndeshja-fundit">
            <h2 class="titulli-nd">Ndeshja më e fundit</h2>
            <div class="skuadrat">
                <div class="skd">
                    <img src="../images/logo-drita.png" alt="KV Drita">
                    <span>KV Drita</span>
                </div>
                <div class="vs">VS</div>
                <div class="skd">
                    <img src="../images/ferizaj-logo.png" alt="KV Ferizaji">
                    <span>KV Ferizaji</span>
                </div>
            </div>
            <div class="sets">
                <div class="set"><span>Set 1:</span><span>25 - 18</span></div>
                <div class="set"><span>Set 2:</span><span>22 - 25</span></div>
                <div class="set"><span>Set 3:</span><span>25 - 20</span></div>
                <div class="set"><span>Set 4:</span><span>25 - 23</span></div>
            </div>
        </div>
    </section>

    <section class="num1">
        <div class="permbajtja">
            <!-- STATISTIKAT - zëvendëso tre divat statike -->
<?php foreach ($stats as $label => $data): ?>
    <div class="item1">
        <i class="ikona fa-solid <?= $data['ikona'] ?>"></i>
        <div class="numri"><?= $data['numri'] ?></div>
        <div class="pershkrimi"><?= $label ?></div>
    </div>
<?php endforeach; ?>
        </div>
    </section>


    <section class="info-grid-modern">
    <div class="section-title-wrapper">
        <h2 class="title-dark" style="text-align: center; color:#ffb400; font-size: 45px;">NJIHUNI MË SHUMË ME NE</h2>
        <br><br>
        <div class="line-gold"></div>
    </div>

    <div class="grid-container">
        <div class="left-column">
            <div class="info-card small-card">
                <img src="../Images/Dyqani.png" alt="Dyqani">
                <div class="card-content">
                    <h3>DRITA SHOP</h3>
                    <a href="../Pages/shop.php" class="link-btn">SHIKO PRODUKTET →</a>
                </div>
            </div>

            <div class="info-card small-card">
                <img src="../Images/Screenshot 2026-01-02 011303.png" alt="Sponsoret">
                <div class="card-content">
                    <h3>SPONSORËT TANË</h3>
                    <a href="../Pages/sponsors.php" class="link-btn">MË SHUMË →</a>
                </div>
            </div>
        </div>

        <div class="right-column">
            <div class="info-card big-card">
                <img src="../Images/uclamen.jpg" alt="Ekipi">
                <div class="card-content">
                    <h3>EKIPI I VOLEJBOLLIT</h3>
                    <a href="../Pages/lojtaret.php" class="link-btn">MË SHUMË →</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once '../includes/footer.php'; ?>
    <script src="../Functions/homepagejs.js"></script>
</body>

</html>