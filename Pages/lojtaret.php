<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../classes/Player.php';

$playersData = [
    ['Dilon Latifaj',   22, 'Kosovar', 'Opposite',       10, 'Dilon',   'Dilon'],
    ['Erind Qalaj',     24, 'Kosovar', 'Outside Hitter',  7, 'Erind',   'Erind'],
    ['Ermal Maliqi',    23, 'Kosovar', 'Setter',           4, 'Ermal',   'Ermal'],
    ['Erolind Kerqeli', 25, 'Kosovar', 'Middle Blocker',   9, 'Erolind', 'Erolind'],
    ['Erion Murseli',   21, 'Kosovar', 'Setter',          11, 'Erion',   'Erion'],
    ['Mario Lugaj',     26, 'Shqiptar','Outside Hitter',   6, 'Mario',   'Mario'],
    ['Rilind Gashi',    22, 'Kosovar', 'Libero',           1, 'Rilind',  'Rilind'],
    ['Rinor Hazrolli',  24, 'Kosovar', 'Middle Blocker',   5, 'Rinor',   'Rinor'],
    ['Freskim Mehmeti', 27, 'Kosovar', 'Middle Blocker',   3, 'Freskim', 'Freskim'],
    ['Mal Devaja',      25, 'Kosovar', 'Middle Blocker',   8, 'Mal',     'Mal'],
    ['Carlos Berrios',  29, 'Spanjoll','Opposite',         2, 'Carlos',  'Carlos'],
];

$players = [];
foreach ($playersData as $d) {
    $players[] = new Player($d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $d[6]);
}
usort($players, fn($a, $b) => $a->getJerseyNumber() - $b->getJerseyNumber());
?>
<?php require_once '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KV DRITA | EKIPA</title>
    <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&family=Poppins:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Design/lojtaret.css">
    <link rel="stylesheet" href="../Design/mainstyle.css">
</head>
<body>
<br><br><br>
<section id="hero">
    <div class="parallax-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="header">
            <h1>KV DRITA <span>Lojtarët</span></h1>
        </div>
        <div class="hero-empty-space"></div>
    </div>
</section>

<div class="container">
    <div class="bg-voley"></div>
    
    <div class="slider"> 
        <?php foreach ($players as $player): ?>
            <a href="../Pages/players/<?= $player->getSlug() ?>.html#<?= $player->getSlug() ?>" 
               id="<?= $player->getSlug() ?>" class="card">
               
                <div class="img-holder">
                    <img src="../Images/<?= $player->getPhoto() ?>.jpg" 
                         alt="<?= htmlspecialchars($player->getName()) ?>">
                </div>
                
                <div class="info">
                    <h2><?= htmlspecialchars($player->getName()) ?></h2>
                    <p><?= htmlspecialchars($player->getPosition()) ?></p>
                </div>
                
            </a>
        <?php endforeach; ?>
    </div> </div>

<?php require_once '../includes/footer.php'; ?>

<script src="../Functions/lojtaret.js"></script>
<script src="../Functions/homepagejs.js"></script>
</body>
</html>