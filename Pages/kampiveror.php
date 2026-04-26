<?php

if (session_status() === PHP_SESSION_NONE) session_start();

$pageTitle = 'Kampi veror';
require_once '../includes/header.php';
$success_msg = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Pastrimi i të dhënave (Sanitization) për siguri
    $emri        = htmlspecialchars(trim($_POST['emri']));
    $mosha       = intval($_POST['mosha']);
    $dob         = $_POST['dob'];
    $gjinia      = $_POST['gjinia'];
    $parent_name = htmlspecialchars(trim($_POST['parent_name']));
    $email       = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone       = htmlspecialchars(trim($_POST['phone']));
    $emergency   = htmlspecialchars(trim($_POST['emergency_contact']));
    $skill       = $_POST['skill_level'];
    $medical     = htmlspecialchars(trim($_POST['medical']));

    // Validimi i thjeshtë
    if (empty($emri) || strlen($emri) < 3) {
        $errors[] = "Emri i plotë duhet të jetë mbi 2 shkronja.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresa e email-it nuk është e saktë.";
    }
    if ($mosha < 15 || $mosha > 18) {
        $errors[] = "Mosha e lejuar është vetëm 15-18 vjeç.";
    }
    if (!isset($_POST['terms'])) {
        $errors[] = "Duhet të pranoni kushtet e pjesëmarrjes.";
    }

    // Nëse nuk ka gabime
    if (empty($errors)) {
        // Këtu mund të shtohet lidhja me Database në të ardhmen
        $success_msg = "Urime $emri! Regjistrimi juaj për kampin 2025 u pranua. Do t'ju dërgojmë detajet në $email.";
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elita Volejboll Kamp 2025</title>
    <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link rel="stylesheet" href="../Design/kampiveror.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Design/mainstyle.css">
</head>
<body>
    <section id="hero">
        <div class="parallax-bg"></div>
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <div class="hero-content">
                <h4>Eksperienca Verore 2025</h4>
                <h1 class="hero-title">KAMPI ELITAR I VOLEJBOLLIT</h1>
                <p>Një javë intensive trajnimi dhe relaksi në luks. Për meshkujt 15-18 vjeç që kërkojnë të ngrenë lojën e tyre në nivelin tjetër në Max Royal G Conference & SPA.</p>
                <a href="#registration" class="btn btn-yellow btn-large">Rezervo Vendin Tënd</a>
            </div>
            <div class="hero-empty-space"></div>
        </div>
    </section>

    <section id="hotel-amenities" class="section-pad">
        <div class="container">
            <div class="section-header text-center">
                <h3>Luks & Rehati në <span class="accent-text">Max Royal G</span></h3>
                <p>Ne besojmë se performanca kulmore kërkon rikuperim kulmor. Shijoni kushtet premium.</p>
            </div>

            <div class="feature-row">
                <div class="feature-image placeholder-img">
                     <img src="../images/Ushqime.jpg" alt="Ushqime">
                </div>
                <div class="feature-text">
                    <h4>Gastronomia Sportive</h4>
                    <p>Ushqim i kuruar për atletë. Përfshin mëngjesin, drekën dhe darkën e pasur me vlera ushqyese, plus pije pa limit gjatë gjithë ditës.</p>
                </div>
            </div>

            <div class="feature-row feature-reverse">
                <div class="feature-text">
                    <h4>Spa & Wellness Center</h4>
                    <p>Rikuperoni muskujt pas stërvitjes. Hyrje ekskluzive në Spa Center (10:00-21:00) duke përfshirë Sauna, Jacuzzi moderne dhe banjo me avull.</p>
                </div>
                <div class="feature-image placeholder-img">
                     <img src="../images/SPA.jpg" alt="Spa & Wellness Center">
                </div>
            </div>
        </div>
    </section>

    <section id="camp-details" class="section-pad bg-secondary">
        <div class="container">
            <div class="section-header text-center">
                <h3>Detajet e <span class="accent-text">Kampit</span></h3>
                <p>Çfarë përfshihet në paketën tuaj 5-ditore.</p>
            </div>
            <div class="modern-grid">
                <div class="detail-card"><h4>Kohëzgjatja</h4><p class="highlight">5 Ditë (4 Netë)</p></div>
                <div class="detail-card"><h4>Kriteret</h4><p class="highlight">Mosha 15-18 vjeç</p></div>
                <div class="detail-card"><h4>Trajnerët</h4><p class="highlight">Staf Elitar</p></div>
                <div class="detail-card"><h4>Akomodimi</h4><p class="highlight">Max Royal G</p></div>
                <div class="detail-card price-card"><h4>Investimi Juaj</h4><p class="price-highlight">420€</p></div>
            </div>
        </div>
    </section>

    <section id="registration" class="section-pad bg-secondary">
        <div class="container">
            <div class="section-header text-center">
                <h3>Formulari i <span class="accent-text">Regjistrimit</span></h3>
                <p>Vendet janë të limituara. Siguroni pjesëmarrjen tuaj sot.</p>
            </div>
            
            <div class="registration-form-container">

                <?php if (!empty($errors)): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                        <strong>Ju lutem korrigjoni gabimet:</strong>
                        <ul style="margin-top: 10px;">
                            <?php foreach ($errors as $error): ?> <li><?= $error ?></li> <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success_msg): ?>
                    <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                        <i class="fas fa-check-circle"></i> <?= $success_msg ?>
                    </div>
                <?php endif; ?>
                <form id="kampForm" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]); ?>#registration" method="post">
                    
                    <div class="form-section">
                        <h4 class="form-header">Të dhënat e Atletit</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="emri">Emri i Plotë</label>
                                <input type="text" id="emri" name="emri" class="form-control" value="<?= isset($emri) ? $emri : '' ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="mosha">Mosha (15-18)</label>
                                <input type="number" id="mosha" name="mosha" class="form-control" min="15" max="18" value="<?= isset($mosha) ? $mosha : '' ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h4 class="form-header">Kontakti i Prindit</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="parent_name">Emri i Prindit</label>
                                <input type="text" id="parent_name" name="parent_name" class="form-control" value="<?= isset($parent_name) ? $parent_name : '' ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= isset($email) ? $email : '' ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Numri i Telefonit</label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+383 44..." required>
                            </div>
                            <div class="form-group">
                                <label for="emergency_contact">Kontakti Emergjent *</label>
                                <input type="text" id="emergency_contact" name="emergency_contact" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h4 class="form-header">Informacione Sportive</h4>
                        <div class="form-group">
                            <label for="skill_level">Niveli i Lojës *</label>
                            <select id="skill_level" name="skill_level" class="form-control" required>
                                <option value="">Zgjidhni nivelin...</option>
                                <option value="fillestar">Fillestar</option>
                                <option value="mesatar">Mesatar</option>
                                <option value="avancuar">Avancuar</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="checkbox-group">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">Pranoj kushtet e pjesëmarrjes. *</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-submit-block">Përfundo Regjistrimin</button>
                </form>
            </div>
        </div>
    </section>

    <?php require_once '../includes/footer.php'; ?>
    <script src="../Functions/kampiveror.js"></script>
    <script src="../Functions/homepagejs.js"></script>
</body>
</html>