<?php
// ── PHP LOGJIKA — para DOCTYPE ────────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../classes/Staff.php';

// ── STAFI — multidimensional array ───────────────────────────
$stafiData = [
    //  Emri               Mosha  Kombësia    Roli                  Email                      Foto        Slug
    ['Besnik Krasniqi',  52,    'Kosovar',  'President',          'besnik@kvdrita.com',       'Besnik',   'Besnik',    'President'],
    ['Albin Gashi',      45,    'Kosovar',  'Drejtor Sportiv',    'albin@kvdrita.com',        'Albin',    'Albin',     'Director'],
    ['Lorik Shala',      40,    'Kosovar',  'Menaxher i Ekipit',  'lorik@kvdrita.com',        'Lorik',    'Lorik',     'TeamManager'],
    ['Valon Zeqiri',     48,    'Kosovar',  'Kryetrajner',        'valon@kvdrita.com',        'Valon',    'Valon',     'HeadCoach'],
    ['Arbenita Neziri',  35,    'Kosovare', 'Zëvendëstrajner',    'arbenita@kvdrita.com',     'Arbenita', 'Arbenita',  'AssistantCoach'],
    ['Fatmir Berisha',   38,    'Kosovar',  'Scout / Statistikant','fatmir@kvdrita.com',      'Fatmir',   'Fatmir',    'Scoutman'],
    ['Drin Morina',      33,    'Kosovar',  'Trajner Atletik',    'drin@kvdrita.com',         'Drin',     'Drin',      'AthleticTrainer'],
    ['Fatlum Hajrizi',   36,    'Kosovar',  'Fizioterapeut',      'fatlum@kvdrita.com',       'Fatlum',   'Fatlum',    'Physio'],
    ['Luan Kastrati',    50,    'Kosovar',  'Doktor i Ekipit',    'luan@kvdrita.com',         'Luan',     'Luan',      'Doctor'],
];

// ── Krijo objekte Staff ───────────────────────────────────────
$stafi = [];
foreach ($stafiData as $d) {
    $antar = new Staff($d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6]);
    $stafi[] = [
        'object' => $antar,
        'anchor' => $d[7],          // p.sh. "President", "HeadCoach"
        'emailValid' => $antar->isValidEmail(),
    ];
}

// ── Sortim alfabetik sipas emrit (usort me OOP getter) ───────
usort($stafi, fn($a, $b) =>
    strcmp($a['object']->getName(), $b['object']->getName())
);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KV DRITA | STAFI</title>
    <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Poppins:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Design/stafi.css">
    <link rel="stylesheet" href="../Design/mainstyle.css">
</head>
<body>

<?php require_once '../includes/header.php'; ?>

<br><br><br>
<section id="hero">
    <div class="parallax-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="header">
            <h1>KV DRITA <span>STAFI ZYRTAR</span></h1>
        </div>
        <div class="hero-empty-space"></div>
    </div>
</section>

<div class="container">
    <div class="bg-voley"></div>
    <div class="slider">

        <?php foreach ($stafi as $antar):
            $s = $antar['object'];  // objekti Staff
        ?>
            <a href="AntaretStafi/<?= $s->getSlug() ?>.html#<?= $antar['anchor'] ?>"
               id="<?= $antar['anchor'] ?>"
               class="card"
               title="<?= htmlspecialchars($s->getInfo()) ?>">

                <div class="img-holder">
                    <img src="../Images/<?= $s->getPhoto() ?>.jpg"
                         alt="<?= htmlspecialchars($s->getName()) ?>">
                </div>

                <div class="info">
                    <p class="pos" <?= $antar['anchor']==='HeadCoach' ? 'style="color:#ffcc00"' : '' ?>>
                        <?= htmlspecialchars($s->getRole()) ?>
                    </p>
                    <p class="name"><?= htmlspecialchars($s->getName()) ?></p>
                </div>

            </a>
        <?php endforeach; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<script src="../Functions/stafi.js"></script>
<script src="../Functions/homepagejs.js"></script>
</body>
</html>