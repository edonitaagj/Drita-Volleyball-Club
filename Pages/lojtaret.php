<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';
require_once '../classes/Player.php';

// Merr lojtarët nga databaza
$result  = mysqli_query($conn, "SELECT * FROM lojtaret WHERE aktiv = 1 ORDER BY numri_fanelles ASC");
$players = [];
while ($row = mysqli_fetch_assoc($result)) {
    $players[] = new Player(
        $row['emri'],
        $row['mosha'],
        $row['kombesia'],
        $row['pozita'],
        $row['numri_fanelles'],
        $row['foto'],
        $row['slug']
    );
}
mysqli_close($conn);

$pageTitle = 'Lojtarët';
require_once '../includes/header.php';
?>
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
    </div>
</section>

<div class="container">
    <div class="bg-voley"></div>
    <div class="slider">
        <?php foreach ($players as $player): ?>
            <a href="../Pages/players/<?= $player->getSlug() ?>.html#<?= $player->getSlug() ?>"
               id="<?= $player->getSlug() ?>" class="card">
               <div class="img-holder">
                    <img src="../images/<?= $player->getPhoto() ?>.jpg"
                         alt="<?= htmlspecialchars($player->getName()) ?>">
                </div>
                <div class="info">
                    <h2><?= htmlspecialchars($player->getName()) ?></h2>
                    <p><?= htmlspecialchars($player->getPosition()) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<script src="../Functions/lojtaret.js"></script>
<script src="../Functions/homepagejs.js"></script>
</body>
</html>