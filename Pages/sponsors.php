
<?php
$pageTitle = 'Sponsorët';
require_once '../includes/header.php';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sponsorët - KV Drita</title>
     <link rel="icon" type="image/png" href="../images/logo-drita.png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../Design/mainstyle.css">
    <link rel="stylesheet" href="../Design/sponsors.css">
</head>

<body>
     <br><br><br>
    
    <section id="hero" >

       
    <div class="parallax-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="header">
            <h1>KV DRITA <span>Sponsorët</span></h1>
            <div class="notice-box">
                <i class="fas fa-info-circle"></i> 
                Klikoni mbi logo për të vizituar webfaqen e partnerit
            </div>
        </div>
        <div class="hero-empty-space"></div>
    </div>
    </section>

    <div class="sponsor-container" id="containerSponsors">
        <div class="bg-voley"></div>

        <a href="https://interex-rks.com/" target="_blank" class="sponsor-box">
            <img src="../Images/interex.jpg" alt="Interex">
        </a>

        <a href="https://www.ipko.com" target="_blank" class="sponsor-box">
            <img src="../Images/ipko.jpg" alt="IPKO">
        </a>

        <a href="https://jysk.com" target="_blank" class="sponsor-box">
            <img src="../Images/jysk.jpg" alt="JYSK">
        </a>

        <a href="https://www.missinisweets.com/" target="_blank" class="sponsor-box">
            <img src="../Images/missini.jpg" alt="Missini">
        </a>

        <a href="https://www.kfc.com/" target="_blank" class="sponsor-box">
            <img src="../Images/Kfc.jpg" alt="KFC">
        </a>

        <a href="https://hibpetrol.com" target="_blank" class="sponsor-box">
            <img src="../Images/hib.jpg" alt="HIB Petrol">
        </a>

        <a href="https://fitorja.eu/" target="_blank" class="sponsor-box">
            <img src="../Images/fitorja.jpg" alt="Fitorja SHPK">
        </a>

        <a href="https://delivery.hebskosova.com/" target="_blank" class="sponsor-box">
            <img src="../Images/hebs.jpg" alt="HEBS">
        </a>
        
        <a href="https://bkt-ks.com" target="_blank" class="sponsor-box">
            <img src="../Images/bkt.jpg" alt="BKT">
        </a>

        <a href="https://www.bpbbank.com/en/" target="_blank" class="sponsor-box">
            <img src="../Images/bpb.jpg" alt="BPB">
        </a>

        <a href="https://kukur.me/ndertimtari/mada-group-shpk" target="_blank" class="sponsor-box">
            <img src="../Images/mada.jpg" alt="Mada Group">
        </a>

        <a href="https://www.guris.com.tr/EN,2551/air-energy-shpk.html" target="_blank" class="sponsor-box">
            <img src="../Images/guris.jpg" alt="Air Energy">
        </a>

        <a href="https://order.properpizza.com/" target="_blank" class="sponsor-box">
            <img src="../Images/proper.pizza.jpg" alt="Proper Pizza">
        </a>

        <a href="https://telkos.net/" target="_blank" class="sponsor-box">
            <img src="../Images/telkos.jpg" alt="Telkos">
        </a>

        <a href="https://www.kosovo.shell.com/" target="_blank" class="sponsor-box">
            <img src="../Images/shell.jpg" alt="Shell Kosova">
        </a>

        <a href="https://albigroup.com/" target="_blank" class="sponsor-box">
            <img src="../Images/albi.jpg" alt="Albi Group">
        </a>

        <a href="https://devolligroup.com" target="_blank" class="sponsor-box">
            <img src="../Images/devolli.jpg" alt="Devolli Group">
        </a>

        <a href="https://stonecastlewine.com" target="_blank" class="sponsor-box">
            <img src="../Images/stonecastle.jpg" alt="Stone Castle">
        </a>

        <a href="https://spar-international.com/country/sparkosovo/" target="_blank" class="sponsor-box">
            <img src="../Images/spar.jpg" alt="Spar">
        </a>

        <a href="https://intersportks.com/" target="_blank" class="sponsor-box">
            <img src="../Images/intersport.jpg" alt="Intersport">
        </a>

    </div>

    <div class="button-container">
        <button id="btnLoadMore" class="btn-more">ME SHUMË</button>
    </div>
<?php require_once '../includes/footer.php'; ?>
    <script src="../Functions/sponsors.js"></script>
    <script src="../Functions/homepagejs.js"></script>
</body>
</html>