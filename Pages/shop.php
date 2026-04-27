<?php
$pageTitle = 'Dyqani';
$extraCss  = ['shop.css'];
$extraJs   = ['shop.js'];
require_once '../includes/header.php';

// array multidimensional
$produktet = [
    ['id'=>1,  'emri'=>'Fanellë Drita - Home',          'cmimi'=>35.00, 'foto'=>'flannel.png'],
    ['id'=>2,  'emri'=>'Pantallona të shkurtra - Home', 'cmimi'=>20.00, 'foto'=>'shorts.png'],
    ['id'=>3,  'emri'=>'Fanellë Drita - Away',          'cmimi'=>40.00, 'foto'=>'flannelDrita2.png'],
    ['id'=>4,  'emri'=>'Pantallona - Away',             'cmimi'=>30.00, 'foto'=>'shortsDrita2.png'],
    ['id'=>5,  'emri'=>'Bluzë Drita',                   'cmimi'=>12.00, 'foto'=>'blouseDrita2.png'],
    ['id'=>6,  'emri'=>'Duks Drita',                    'cmimi'=>30.00, 'foto'=>'hoodie.png'],
    ['id'=>7,  'emri'=>'Xhaketë Drita',                 'cmimi'=>40.00, 'foto'=>'jacket.png'],
    ['id'=>8,  'emri'=>'Kapelë Drita',                  'cmimi'=>5.00,  'foto'=>'cap.png'],
    ['id'=>9,  'emri'=>'Duks i kaltër Drita',           'cmimi'=>40.00, 'foto'=>'hoodieDrita2.png'],
    ['id'=>10, 'emri'=>'Jelek Drita',                   'cmimi'=>35.00, 'foto'=>'pufferJacket.png'],
    ['id'=>11, 'emri'=>'Çantë shpine Drita',            'cmimi'=>25.00, 'foto'=>'backpack.png'],
    ['id'=>12, 'emri'=>'Qorape sportive',               'cmimi'=>7.00,  'foto'=>'socks.png'],
    ['id'=>13, 'emri'=>'Mbajtëse çelësash',             'cmimi'=>5.00,  'foto'=>'keychain.png'],
    ['id'=>14, 'emri'=>'Shishe Uji Sportive',           'cmimi'=>6.00,  'foto'=>'waterbottle.png'],
    ['id'=>15, 'emri'=>'Mbështjellëse telefoni',        'cmimi'=>3.00,  'foto'=>'phonecase.png'],
];

// sortim sipas cmimit
usort($produktet, fn($a, $b) => $a['cmimi'] <=> $b['cmimi']);

// logjika e shtimit ne shport
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produkt_id'])) {
    $pid = (int)$_POST['produkt_id'];
    foreach ($produktet as $p) {
        if ($p['id'] === $pid) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            $exists = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] === $pid) { $item['sasia']++; $exists = true; break; }
            }
            if (!$exists) {
                $_SESSION['cart'][] = [
                    'id'    => $pid,
                    'emri'  => $p['emri'],
                    'cmimi' => $p['cmimi'],
                    'sasia' => 1,
                    'foto'  => $p['foto'],
                ];
            }
            if (!isset($_SESSION['bonuset'])) $_SESSION['bonuset'] = 0;
            $_SESSION['bonuset']++;
            $cartMsg = "✅ " . htmlspecialchars($p['emri']) . " u shtua në cart!";
            break;
        }
    }
}

// pastro shporten
if (isset($_GET['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: shop.php");
    exit();
}

// total shporta
$cartTotal = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartTotal += $item['cmimi'] * $item['sasia'];
    }
    $bonusAktual = $_SESSION['bonuset'] ?? 0;
    if ($bonusAktual >= 5) {
        $cartTotal = $cartTotal * 0.80;
        $zbritjeMsg = "🎉 20% zbritje aplikuar!";
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dyqani - KV Drita</title>
    <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
    <link rel="stylesheet" href="../Design/shop.css"> 
    <link rel="stylesheet" href="../Design/mainstyle.css">
    <style>
        .hidden { display: none !important; }
        .popUp { display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); }
    </style>
</head>
<body>    
    <section id="hero">
         <div class="parallax-bg"></div>
         <div class="hero-overlay"></div>
         <div class="container hero-container">
        <div class="hero-content">
            <h3 style="font-size: 4rem; font-weight: 700;text-align: center;">DYQANI ONLINE</h3>
            <p style="font-size: 1.5rem; margin-top: 15px; color:#FFC107; text-align: center;">Blej fanellat dhe aksesorët e klubit KV Drita</p>
        </div>
      </section>

    <?php if (isset($cartMsg)): ?>
        <div style="background:rgba(0,200,0,0.1);border:1px solid green;padding:10px;border-radius:6px;margin:10px 20px; color: green; text-align:center;">
            <?= $cartMsg ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
        <div style="background:#001F3F;border:1px solid #FFD700;padding:20px;margin:20px;border-radius:10px">
            <h3 style="color:#FFD700">🛒 Cart (<?= count($_SESSION['cart']) ?> produkte)</h3>
            <?php foreach ($_SESSION['cart'] as $item): ?>
                <p style="color:white"><?= htmlspecialchars($item['emri']) ?> x<?= $item['sasia'] ?> — €<?= number_format($item['cmimi'] * $item['sasia'], 2) ?></p>
            <?php endforeach; ?>
            <p style="color:#FFD700"><strong>Total: €<?= number_format($cartTotal, 2) ?></strong></p>
            <?php if (isset($zbritjeMsg)): ?>
                <p style="color:#4CAF50"><?= $zbritjeMsg ?></p>
            <?php endif; ?>
            <a href="?clear_cart=1" style="color:red;font-size:0.9rem; text-decoration: none;">🗑️ Pastro Cart</a>
        </div>
    <?php endif; ?>

    <section class="klasaProd">
        <h2 class="section-title">Koleksioni Ynë</h2>
        <div class="produktContainer" id="produktContainerID">
            <?php foreach ($produktet as $p): ?>
                <div class="katroriProd">
                    <img src="../images/<?= $p['foto'] ?>" class="fotoProd" onerror="this.src='https://via.placeholder.com/300'">
                    <div class="infoProd">
                        <h3 class="titulliProd"><?= $p['emri'] ?></h3>
                        <div class="cmimiProd"><?= number_format($p['cmimi'], 2) ?> €</div>
                        <button class="bliTani" onclick="hapModalin(<?= $p['id'] ?>, '<?= $p['emri'] ?>', '<?= $p['cmimi'] ?>', '../images/<?= $p['foto'] ?>')">Bli Tani</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="popUp" id="popUpID">
        <div class="popUp-permbajtje">
            <div class="mbyllPopUp" id="mbyllPopUpID" onclick="mbyllModalin()">&times;</div>
            <div class="popUpPamje">
                <div class="popUpFotoKlas">
                    <img id="popUpFoto" src="" alt="Produkti">
                </div>
                <div class="popUp-detaje">
                    <h2 id="popUpTitulli">Titulli Produktit</h2>
                    <div id="popUpCmimi" class="cmimi">0.00 €</div>
                    
                    <div class="Pagesa">
                        <h4>Zgjidh Mënyrën e Pagesës:</h4>
                        <div class="menyraPageses">
                            <button class="paguaj-buton" id="btnCard" onclick="ndryshoMetoden('card', this)">
                                <i class="fa-regular fa-credit-card"></i> Kartë
                            </button>
                            <button class="paguaj-buton" id="btnPaypal" onclick="ndryshoMetoden('paypal', this)">
                                <i class="fa-brands fa-paypal"></i> PayPal
                            </button>
                            <button class="paguaj-buton selected" id="btnCash" onclick="ndryshoMetoden('cash', this)">
                                <i class="fa-solid fa-money-bill-wave"></i> Kesh
                            </button>
                        </div>

                        <form id="formaBlerjes" method="POST" action="shop.php">
                            <input type="hidden" name="produkt_id" id="inputProduktiId">
                            
                            <div id="meKartel" class="detajetPageses hidden">
                                <div class="formulari"><label>Emri në Kartelë</label><input type="text" class="formulariTeDhenat" placeholder="Emri Juaj"></div>
                                <div class="formulari"><label>Numri i Kartelës</label><input type="text" class="formulariTeDhenat" placeholder="0000 0000 0000 0000" maxlength="16"></div>
                            </div>

                            <div id="mePayPal" class="detajetPageses hidden">
                                <div class="formulari"><label>Email i PayPal</label><input type="email" class="formulariTeDhenat" placeholder="emri@shembull.com"></div>
                            </div>

                            <button type="submit" class="konfirmoBlerjen">Konfirmo Blerjen</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // funksioni per hapjen e modalit
        function hapModalin(id, emri, cmimi, foto) {
            document.getElementById('popUpID').style.display = 'block';
            document.getElementById('popUpTitulli').innerText = emri;
            document.getElementById('popUpCmimi').innerText = cmimi + " €";
            document.getElementById('popUpFoto').src = foto;
            document.getElementById('inputProduktiId').value = id; // Vendos ID-ne te forma
        }

        function mbyllModalin() {
            document.getElementById('popUpID').style.display = 'none';
        }

        // funksioni per nderrimin e metodave 
        function ndryshoMetoden(metoda, element) {
            // Hiq listen "selected" nga te gjithe
            document.querySelectorAll('.paguaj-buton').forEach(btn => btn.classList.remove('selected'));
            element.classList.add('selected');

            // Fshih div-et
            document.getElementById('meKartel').classList.add('hidden');
            document.getElementById('mePayPal').classList.add('hidden');

            if(metoda === 'card') {
                document.getElementById('meKartel').classList.remove('hidden');
            } else if(metoda === 'paypal') {
                document.getElementById('mePayPal').classList.remove('hidden');
            }
        }

        // Event listener per mbyllje nese klikohet jashte dritares
        window.onclick = function(event) {
            if (event.target == document.getElementById('popUpID')) {
                mbyllModalin();
            }
        }
    </script>

<?php require_once '../includes/footer.php'; ?>
</body>
</html>