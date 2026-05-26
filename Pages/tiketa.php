<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';

$pageTitle = 'Tiketa';
require_once '../includes/header.php';

$paketat = [
    'single'   => ['titulli'=>'Tiketë e Vetme',  'cmimi'=>10,  'popular'=>false],
    'sezonal'  => ['titulli'=>'Abonimi Sezonal',  'cmimi'=>80,  'popular'=>true],
    'familjar' => ['titulli'=>'Paketa Familjare',  'cmimi'=>25,  'popular'=>false],
];

function sendConfirmTicketEmail($to, $paketa, $sasia, $total, $kodi) {
    $subject = "Konfirmim Tikete - KV Drita";
    $message = "Pershendetje,\n\n"
             . "Rezervimi i tiketave u krye me sukses.\n"
             . "Paketa: $paketa\n"
             . "Sasia: $sasia\n"
             . "Total: €" . number_format($total, 2) . "\n"
             . "Kodi juaj unik: $kodi\n\n"
             . "Faleminderit që mbështetni KV Drita!\n";
    $headers = "From: KV Drita <noreply@kvdrita.com>\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n";
    return function_exists('mail') ? @mail($to, $subject, $message, $headers) : false;
}

$errors   = [];
$success  = '';
$bonusMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emri    = htmlspecialchars(trim($_POST['emri']    ?? ''));
    $email   = htmlspecialchars(trim($_POST['email']   ?? ''));
    $telefon = htmlspecialchars(trim($_POST['telefon'] ?? ''));
    $sasia   = (int)($_POST['sasia']  ?? 0);
    $paketa  = $_POST['paketa']        ?? '';
    $metoda  = $_POST['metoda_pageses'] ?? 'cash';

    if (!preg_match('/^[\w\.\-]+@[\w\.\-]+\.\w{2,}$/', $email))
        $errors[] = "❌ Email i pavlefshëm!";
    if (!preg_match('/^\+3836[0-9]{7,8}$/', $telefon))
        $errors[] = "❌ Numri duhet të fillojë me +3836...";
    if (!preg_match('/^[A-Za-zÀ-ž\s]{2,50}$/', $emri))
        $errors[] = "❌ Emri i pavlefshëm.";
    if ($sasia < 1 || $sasia > 5)
        $errors[] = "❌ Sasia duhet të jetë 1-5!";
    if (!isset($paketat[$paketa]))
        $errors[] = "❌ Zgjidhni një paketë!";

    if (empty($errors)) {
        $total = $paketat[$paketa]['cmimi'] * $sasia;

        if (!isset($_SESSION['bonuset'])) $_SESSION['bonuset'] = 0;
        $_SESSION['bonuset'] += $sasia;

        if ($_SESSION['bonuset'] >= 5) {
            $zbritje  = $total * 0.20;
            $total   -= $zbritje;
            $bonusMsg = "🎉 Ke fituar zbritje 20%! Kursyet €" . number_format($zbritje, 2);
            $_SESSION['bonuset'] = 0;
        }

        // Gjenero kod unik
        $kodi = 'KVD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        // Ruaj në DB
        $fan_id = $_SESSION['user']['id'] ?? null;
        try {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO tiketa (kodi, fan_id, paketa, sasia, cmimi_total, metoda_pageses)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, 'sissds', $kodi, $fan_id, $paketa, $sasia, $total, $metoda);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $emailSent = sendConfirmTicketEmail($email, $paketat[$paketa]['titulli'], $sasia, $total, $kodi);
            if ($emailSent) {
                $success .= " Një email konfirmimi u dërgua në $email.";
            } else {
                $bonusMsg .= " (Emaili konfirmues nuk u dërgua nga serveri.)";
            }
        } catch (Exception $e) {
            // vazhdo edhe pa DB
        }

        $_SESSION['rezervim'] = [
            'emri'   => $emri,
            'email'  => $email,
            'paketa' => $paketat[$paketa]['titulli'],
            'sasia'  => $sasia,
            'total'  => $total,
            'kodi'   => $kodi,
        ];
        setcookie('tiketa_email', $email, time() + 7 * 24 * 3600, '/');
        $success = "✅ Rezervimi u krye! Kodi: <strong>$kodi</strong> — Total: €" . number_format($total, 2);
    }
}

$savedEmail  = $_COOKIE['tiketa_email'] ?? '';
$bonusAktual = $_SESSION['bonuset'] ?? 0;
mysqli_close($conn);
?>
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
<body>
    <section id="ticket-hero" class="ticket-hero">
        <div class="parallax-bg"></div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="ticket-hero-content">
                <h1 class="hero-title">PËRKRAH EKIPIN TONË</h1>
                <h4>Sezoni 2024-2025</h4>
                <br>
                <p>Bli tiketat tani dhe përjetoj emocionin e volejbollit në stadium!</p>
                <br><a href="#ticket-options" class="btn btn-yellow btn-large">
                    <i class="fas fa-ticket-alt"></i> Shiko Opsionet
                </a>
            </div>
        </div>
    </section>

    <!-- Bonus progress -->
    <div style="background:#001F3F;padding:15px;text-align:center;border-bottom:2px solid #FFD700;">
        <p style="color:#FFD700;margin:0;">
            🎯 Bonuset tuaja: <strong><?= $bonusAktual ?>/5</strong>
            — Mblidh 5 pikë dhe merr 20% zbritje!
        </p>
    </div>

    <?php if ($success): ?>
        <div style="background:#d4edda;color:#155724;padding:20px;margin:20px;border-radius:8px;text-align:center;">
            <?= $success ?>
            <?php if ($bonusMsg): ?><br><span style="color:#856404"><?= $bonusMsg ?></span><?php endif; ?>
        </div>
    <?php endif; ?>

    <section id="ticket-options" class="section-pad">
        <div class="container">
            <div class="section-header text-center">
                <h3>Zgjidhni <span class="accent-text">Paketën Tuaj</span></h3>
            </div>
            <div class="tickets-grid">
                <div class="ticket-card">
                    <div class="ticket-header"><h4>Tiketë e Vetme</h4><div class="price">€10<span>/personë</span></div></div>
                    <div class="ticket-features">
                        <p><i class="fas fa-check"></i> Hyrje në një ndeshje</p>
                        <p><i class="fas fa-check"></i> Ulje e përgjithshme</p>
                    </div>
                    <button class="btn-select" data-type="single" data-paketa="single">Zgjidh Këtë</button>
                </div>
                <div class="ticket-card popular">
                    <div class="popular-badge">MË E POPULLARIZUAR</div>
                    <div class="ticket-header"><h4>Abonimi Sezonal</h4><div class="price">€80<span>/sezon</span></div></div>
                    <div class="ticket-features">
                        <p><i class="fas fa-check"></i> Të gjitha ndeshjet</p>
                        <p><i class="fas fa-check"></i> Ulje VIP</p>
                        <p><i class="fas fa-check"></i> Parkim falas</p>
                    </div>
                    <button class="btn-select" data-type="season" data-paketa="sezonal">Zgjidh Këtë</button>
                </div>
                <div class="ticket-card">
                    <div class="ticket-header"><h4>Paketa Familjare</h4><div class="price">€25<span>/familje</span></div></div>
                    <div class="ticket-features">
                        <p><i class="fas fa-check"></i> 2 të rritur + 2 fëmijë</p>
                        <p><i class="fas fa-check"></i> 10% zbritje bufet</p>
                    </div>
                    <button class="btn-select" data-type="family" data-paketa="familjar">Zgjidh Këtë</button>
                </div>
            </div>
        </div>
    </section>

    <section id="checkout" class="section-pad bg-secondary">
        <div class="container">
            <div class="checkout-wrapper">
                <div class="checkout-form">
                    <h3>Detajet e Blerjes</h3>
                    <?php if (!empty($errors)): ?>
                        <div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:5px;margin-bottom:15px;">
                            <?php foreach($errors as $e): ?><p><?= $e ?></p><?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="tiketa.php#checkout">
                        <input type="hidden" name="paketa" id="inputPaketa" value="">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Emri i Plotë *</label>
                                <input type="text" name="emri" class="form-control" required value="<?= htmlspecialchars($_POST['emri'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($savedEmail) ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Telefoni (+3836...) *</label>
                                <input type="tel" name="telefon" class="form-control" required value="<?= htmlspecialchars($_POST['telefon'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Sasia *</label>
                                <select name="sasia" class="form-control">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Metoda e Pagesës *</label>
                            <select name="metoda_pageses" class="form-control">
                                <option value="card">Kartelë Krediti</option>
                                <option value="bank">Transfertë Bankare</option>
                                <option value="cash">Cash në Vend</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                        <div class="checkbox-group">
                            <input type="checkbox" id="terms" name="terms" required>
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
<script>
// Kur klikohet paketa, vendos vlerën në input të fshehur
document.querySelectorAll('.btn-select').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('inputPaketa').value = this.dataset.paketa;
        document.querySelectorAll('.ticket-card').forEach(c => c.style.border='');
        this.closest('.ticket-card').style.border = '2px solid #FFD700';
        document.getElementById('checkout').scrollIntoView({behavior:'smooth'});
    });
});
</script>
<script src="../Functions/homepagejs.js"></script>
</body>
</html>