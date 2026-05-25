<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/config.php';
require_once '../classes/Staff.php';

// ZGJIDHJA PËR DUPLIKATET DHE ONLY_FULL_GROUP_BY:
// Përdorim një Subquery që gjen ID-në e parë (unikale) për secilin emër
$query = "SELECT * FROM stafi WHERE id IN (SELECT MIN(id) FROM stafi GROUP BY emri) ORDER BY emri ASC";
$result = mysqli_query($conn, $query);
$stafi  = []; 

while ($row = mysqli_fetch_assoc($result)) {
    // stafi table has: emri, pozita, pershkrimi, foto, created_at
    $name  = $row['emri'] ?? 'Pa Emër';
    $role  = $row['pozita'] ?? '';
    $photo = $row['foto'] ?? '';

    // build a slug fallback from name if not present in DB
    $slug = $row['slug'] ?? preg_replace('/[^a-z0-9]+/i', '', str_replace(' ', '-', strtolower($name)));

    // Staff constructor expects: name, age, nationality, role, email, photo, slug
    $antar = new Staff($name, 0, '', $role, '', $photo, $slug);

    $stafi[] = [
        'object'     => $antar,
        'anchor'     => $slug,
        'emailValid' => $antar->isValidEmail(),
    ];
}
mysqli_close($conn);

$pageTitle = 'Stafi';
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
    </div>
</section>

<div class="container">
    <div class="bg-voley"></div>
    <div class="slider">
        <?php foreach ($stafi as $antar):
            $s = $antar['object'];
            
            // KONTROLLI I FOTOS:
            // Kontrollojmë nëse emri i fotos përmban prapashtesën. Nëse jo, ia shton automatikisht .jpg si fallback.
            $foto_emri = htmlspecialchars($s->getPhoto() ?: 'placeholder.png');
            if ($foto_emri !== 'placeholder.png' && !strpos($foto_emri, '.')) {
                $foto_emri .= '.jpg'; 
            }
        ?>
            <a href="AntaretStafi/<?= $s->getSlug() ?>.html#<?= $antar['anchor'] ?>"
               id="<?= $antar['anchor'] ?>"
               class="card"
               title="<?= htmlspecialchars($s->getInfo()) ?>">
                <div class="img-holder">
                    <img src="../Images/<?= $foto_emri ?>" alt="<?= htmlspecialchars($s->getName()) ?>">
                </div>
                <div class="info">
                    <p class="pos" <?= $antar['anchor']==='Valon' ? 'style="color:#ffcc00"' : '' ?>>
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