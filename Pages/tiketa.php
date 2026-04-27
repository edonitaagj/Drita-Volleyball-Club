<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blini Tiketa - KV Drita</title>
     <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link rel="stylesheet" href="../Design/kampiveror.css">
    <link rel="stylesheet" href="../Design/tiketa.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../Design/mainstyle.css">
</head>
<?php
$pageTitle = 'Tiketa';
$extraCss  = ['tiketa.css', 'kampiveror.css'];
$extraJs   = ['tiketa.js'];
require_once '../includes/header.php';

// Paketat - associative array
$paketat = [
    'single'   => ['titulli'=>'Tiketë e Vetme',    'cmimi'=>10,  'popular'=>false,
                   'pershkrim'=>'Hyrje në një ndeshje, ulje e përgjithshme'],
    'sezonal'  => ['titulli'=>'Abonimi Sezonal',    'cmimi'=>80,  'popular'=>true,
                   'pershkrim'=>'Të gjitha ndeshjet, ulje VIP, parkim falas'],
    'familjar' => ['titulli'=>'Paketa Familjare',   'cmimi'=>25,  'popular'=>false,
                   'pershkrim'=>'2 të rritur + 2 fëmijë, 10% zbritje bufet'],
];

$errors  = [];
$success = '';
$bonusMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emri    = trim($_POST['emri']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $sasia   = (int)($_POST['sasia']  ?? 0);
    $paketa  = $_POST['paketa']        ?? '';

    // VALIDIM 1: Email
    if (!preg_match('/^[\w\.\-]+@[\w\.\-]+\.\w{2,}$/', $email)) {
        $errors[] = "❌ Email i pavlefshëm!";
    }
    // VALIDIM 2: Telefoni format kosovar
    if (!preg_match('/^\+3836[0-9]{7,8}$/', $telefon)) {
        $errors[] = "❌ Numri duhet të fillojë me +3836... (p.sh +38344123456)";
    }
    // VALIDIM 3: Emri
    if (!preg_match('/^[A-Za-zÀ-ž\s]{2,50}$/', $emri)) {
        $errors[] = "❌ Emri i pavlefshëm (vetëm shkronja, 2-50 karaktere)";
    }
    if ($sasia < 1 || $sasia > 5) {
        $errors[] = "❌ Sasia duhet të jetë 1-5!";
    }
    if (!isset($paketat[$paketa])) {
        $errors[] = "❌ Zgjidhni një paketë!";
    }

    if (empty($errors)) {
        $total  = $paketat[$paketa]['cmimi'] * $sasia;

        // Sistemi i bonuseve për fan
        if (!isset($_SESSION['bonuset'])) $_SESSION['bonuset'] = 0;
        $_SESSION['bonuset'] += $sasia; // +1 bonus për çdo tiketë

        $bonusThreshold = 5; // pas 5 bonuseve → zbritje 20%
        if ($_SESSION['bonuset'] >= $bonusThreshold) {
            $zbritje = $total * 0.20;
            $total   = $total - $zbritje;
            $bonusMsg = "🎉 Urime! Ke fituar zbritje 20%! Keni kursyer €" . number_format($zbritje, 2);
            $_SESSION['bonuset'] = 0; // resetim pas zbritjes
        }

        $_SESSION['rezervim'] = [
            'emri'   => $emri,
            'email'  => $email,
            'paketa' => $paketat[$paketa]['titulli'],
            'sasia'  => $sasia,
            'total'  => $total,
        ];
        setcookie('tiketa_email', $email, time() + 7 * 24 * 3600, '/');
        $success = "✅ Rezervimi u krye! Total: €" . number_format($total, 2);
    }
}
$savedEmail = $_COOKIE['tiketa_email'] ?? '';
$bonusAktual = $_SESSION['bonuset'] ?? 0;
?>
<body>
    <section id="ticket-hero" class="ticket-hero">
        <div class="parallax-bg"></div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="ticket-hero-content">
                
                <h1 class="hero-title">PËRKRAH EKIPIN TONË</h1>
                <h4>Sezoni 2024-2025</h4>
                <br>
                <p>Bli tiketat tani dhe përjetoj emocionin e volejbollit në stadium! Ndez atmosferën me ne.</p>
                <br><a href="#ticket-options" class="btn btn-yellow btn-large">
                    <i class="fas fa-ticket-alt"></i> Shiko Opsionet
                </a>
                
            </div>
        </div>
    </section>

   
    <section class="info-banner">
        <div class="container">
            <div class="info-grid">
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Vendi</h4>
                        <p>📍 Palestra sportive - Gjilan</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-calendar-alt"></i>
                    <div>
                        <h4>Data</h4>
                        <p>Çdo të shtunë, ora 18:00</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-users"></i>
                    <div>
                        <h4>Kapaciteti</h4>
                        <p>2,500 vizitorë për ndeshje</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   
    <section id="ticket-options" class="section-pad">
        <div class="container">
            <div class="section-header text-center">
                <h3>Zgjidhni <span class="accent-text">Paketen Tuaj</span></h3>
                <p>Opsione fleksibël për të gjitha preferencat</p>
            </div>

            <div class="tickets-grid">
                
                <div class="ticket-card">
                    <div class="ticket-header">
                        <h4>Tiketë e Vetme</h4>
                        <div class="price">€10<span>/personë</span></div>
                    </div>
                    <div class="ticket-features">
                        <p><i class="fas fa-check"></i> Hyrje në një ndeshje</p>
                        <p><i class="fas fa-check"></i> Ulje në sektorin e përgjithshëm</p>
                        <p><i class="fas fa-check"></i> Mundësi për blerje ushqimesh</p>
                        <p><i class="fas fa-times"></i> Parkim falas</p>
                    </div>
                    <button class="btn-select" data-type="single">Zgjidh Këtë</button>
                </div>

               
                <div class="ticket-card popular">
                    <div class="popular-badge">MË E POPULLARIZUAR</div>
                    <div class="ticket-header">
                        <h4>Abonimi Sezonal</h4>
                        <div class="price">€80<span>/sezon</span></div>
                    </div>
                    <div class="ticket-features">
                        <p><i class="fas fa-check"></i> Hyrje në të gjitha ndeshjet</p>
                        <p><i class="fas fa-check"></i> Ulje VIP (rreshtat e parë)</p>
                        <p><i class="fas fa-check"></i> Parkim falas në stadium</p>
                        <p><i class="fas fa-check"></i> Pije falas në çdo ndeshje</p>
                        <p><i class="fas fa-check"></i> Mundësi për takim me lojtarët</p>
                    </div>
                    <button class="btn-select" data-type="season">Zgjidh Këtë</button>
                </div>

                
                <div class="ticket-card">
                    <div class="ticket-header">
                        <h4>Paketa Familjare</h4>
                        <div class="price">€25<span>/familje</span></div>
                    </div>
                    <div class="ticket-features">
                        <p><i class="fas fa-check"></i> 2 të rritur + 2 fëmijë</p>
                        <p><i class="fas fa-check"></i> Ulje në sektor familjar</p>
                        <p><i class="fas fa-check"></i> Kokërr pambuku për fëmijë</p>
                        <p><i class="fas fa-check"></i> 10% zbritje në bufet</p>
                    </div>
                    <button class="btn-select" data-type="family">Zgjidh Këtë</button>
                </div>
            </div>
        </div>
    </section>

    
    <section id="checkout" class="section-pad bg-secondary">
        <div class="container">
            <div class="checkout-wrapper">
                <div class="order-summary">
                    <h3>Përmbledhja e Porosisë</h3>
                    <div class="summary-item">
                        <span id="selected-type">Asnjë opsion i zgjedhur</span>
                        <span id="selected-price">€0</span>
                    </div>
                    <div class="summary-total">
                        <strong>Totali:</strong>
                        <strong id="total-price">€0</strong>
                    </div>
                    <div class="selected-info">
                        <p><i class="fas fa-info-circle"></i> Zgjidhni një opsion më lart për të vazhduar</p>
                    </div>
                </div>

                <div class="checkout-form">
                    <h3>Detajet e Blerjes</h3>
                    <form id="ticketForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullname">Emri i Plotë *</label>
                                <input type="text" id="fullname" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Telefoni *</label>
                                <input type="tel" id="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Sasia *</label>
                                <select id="quantity">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="payment">Metoda e Pagesës *</label>
                            <select id="payment">
                                <option value="card">Kartelë Krediti</option>
                                <option value="bank">Transfertë Bankare</option>
                                <option value="cash">Cash në Vend</option>
                            </select>
                        </div>

                        <div class="checkbox-group">
                            <input type="checkbox" id="terms" required>
                            <label for="terms">Pranoj kushtet e blerjes *</label>
                        </div>

                        <button type="submit" class="btn btn-yellow btn-large btn-block">
                            <i class="fas fa-lock"></i> PAGUANI TANI
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php require_once '../includes/footer.php'; ?>
    <script src="../Functions/kampiveror.js"></script>
    <script src="../Functions/tiketa.js"></script>
    <script src="../Functions/homepagejs.js"></script>
</body>
</html>