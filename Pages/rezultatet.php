<?php
$pageTitle = 'Rezultatet';
require_once '../includes/header.php';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezultatet - KV Drita</title>
     <link rel="icon" type="image/png" href="../images/logo-drita.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../Design/rezultatet.css"> 
    <link rel="stylesheet" href="../Design/mainstyle.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
         <section id="hero">
         <div class="parallax-bg"></div>
         <div class="hero-overlay"></div>
         <div class="container hero-container">
        <div class="hero-content">
            <h3 style="font-size: 4rem; font-weight: 700;">REZULTATET ZYRTARE</h3>
            <p style="font-size: 1.5rem; margin-top: 15px; color:#FFC107;">Sezoni 2024/2025</p>
        </div>
        <div class="hero-empty-space">
        </div>
      </section>




    <section class="klasaProd">
        <h2 class="tabelaNdeshjet">Renditja Tabelare</h2>

        <div style="max-width: 500px; margin: 0 auto 40px auto;">
            <input type="text" id="inputKerko" class="formulariTeDhenat" placeholder="Kërko ekipin..." onkeyup="kerkoGjithçka()">
        </div>
        
        <div class="tabela">
            <table class="tabela-rez">
                <thead>
                    <tr>
                        <th>Pozita</th>
                        <th>Klubi</th>
                        <th>Ndeshje</th>
                        <th>Fitore</th>
                        <th>Humbje</th>
                        <th>Pikë</th>
                    </tr>
                </thead>
                <tbody id="trupiTabeles">
                    <tr class="ekipi-favorit">
                        <td>1</td>
                        <td><img src="../images/logo-drita.png" style="width:20px;"> KV DRITA</td>
                        <td>12</td>
                        <td>11</td>
                        <td>1</td>
                        <td>32</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><img src="../images/skenderbeu-logo.png" style="width: 20px;">KV SKËNDERBEU</td>
                        <td>12</td>
                        <td>9</td>
                        <td>3</td>
                        <td>26</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><img src="../images/peja-logo.webp" style="width: 20px;">KV PEJA</td>
                        <td>12</td>
                        <td>8</td>
                        <td>4</td>
                        <td>23</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td><img src="../images/prishtina-logo.png" style="width: 20px;">KV PRISHTINA</td>
                        <td>12</td>
                        <td>7</td>
                        <td>5</td>
                        <td>20</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td><img src="../images/ferizaj-logo.png" style="width: 20px;">KV FERIZAJ</td>
                        <td>12</td>
                        <td>5</td>
                        <td>7</td>
                        <td>16</td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td><img src="../images/theranda-logo.webp" style="width: 20px;">KV THERANDA</td>
                        <td>12</td>
                        <td>4</td>
                        <td>8</td>
                        <td>13</td>
                    </tr>
                    <tr>
                        <td>7</td>
                        <td><img src="../images/luboteni-logo.png" style="width: 20px;">KV LUBOTENI</td>
                        <td>12</td>
                        <td>3</td>
                        <td>9</td>
                        <td>9</td>
                    </tr>
                    <tr>
                        <td>8</td>
                        <td><img src="../images/vllaznimi-logo.jpg" style="width: 20px;">KV VËLLAZNIMI</td>
                        <td>12</td>
                        <td>1</td>
                        <td>11</td>
                        <td>5</td>
                    </tr>
                </tbody>
            </table>
        </div>

    <section class="klasaProd">
        <h2 class="tabelaNdeshjet">Tabela dhe Ndeshjet</h2>

        
        <div class="produktContainer">
            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV DRITA - KV PEJA</h3>
                    <div class="cmimiProd">3 - 1</div>
                    <button class="bliTani" 
                        data-ekipet="KV DRITA - KV PEJA" data-data="12 Tetor 2025" data-ora="18:00" 
                        data-salla="Bashkim Selishta" data-ylli="Dilon Latifaj"
                        data-setet="25-20, 22-25, 25-18, 25-21, -">Detajet</button>
                </div>
            </div>

            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV PRISHTINA - KV THERANDA</h3>
                    <div class="cmimiProd">3 - 0</div>
                    <button class="bliTani" 
                        data-ekipet="KV PRISHTINA - KV THERANDA" data-data="19 Tetor 2025" data-ora="17:00" 
                        data-salla="Salla e Sporteve, Mitrovicë" data-ylli="Filan Fisteku"
                        data-setet="25-15, 25-19, 25-12, -, -">Detajet</button>
                </div>
            </div>

            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV VËLLAZNIMI - KV FERIZAJ</h3>
                    <div class="cmimiProd">2 - 3</div>
                    <button class="bliTani" 
                        data-ekipet="KV VËLLAZNIMI - KV FERIZAJ" data-data="26 Tetor 2025" data-ora="19:00" 
                        data-salla="Bashkim Selishta" data-ylli="Filan Fisteku"
                        data-setet="25-23, 20-25, 25-22, 18-25, 12-15">Detajet</button>
                </div>
            </div>

            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV SKËNDERBEU - KV DRITA</h3>
                    <div class="cmimiProd">3 - 2</div>
                    <button class="bliTani" 
                        data-ekipet="KV SKËNDERBEU - KV DRITA" data-data="02 Nëntor 2025" data-ora="16:00" 
                        data-salla="Salla '1 Tetori', Prishtinë" data-ylli="Erind Qalaj"
                        data-setet="21-25, 25-23, 25-20, 23-25, 15-10">Detajet</button>
                </div>
            </div>

            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV PEJA - KV PRISHTINA</h3>
                    <div class="cmimiProd">3 - 2</div>
                    <button class="bliTani" 
                        data-ekipet="KV PEJA - KV PRISHTINA" data-data="09 Nëntor 2025" data-ora="18:30" 
                        data-salla="Bashkim Selishta, Gjilan" data-ylli="Filan Fisteku"
                        data-setet="25-27, 25-22, 20-25, 25-23, 15-13">Detajet</button>
                </div>
            </div>
            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV DRITA - KV VËLLAZNIMI</h3>
                    <div class="cmimiProd">3 - 0</div>
                    <button class="bliTani" 
                        data-ekipet="KV DRITA - KV VËLLAZNIMI" data-data="10 Nëntor 2024" data-ora="16:00" 
                        data-salla="Salla '1 Tetori', Prishtinë" data-ylli="Ermal Maliqi"
                        data-setet="25-10, 25-14, 25-18, -, -">Detajet</button>
                </div>
            </div>
            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV DRITA - KV THERANDA</h3>
                    <div class="cmimiProd">3 - 1</div>
                    <button class="bliTani" 
                        data-ekipet="KV DRITA - KV THERANDA" data-data="20 Nëntor 2024" data-ora="18:30" 
                        data-salla="Salla e Sporteve" data-ylli="Erolind Kerqeli"
                        data-setet="25-19, 21-25, 25-22, 25-20, -">Detajet</button>
                </div>
            </div>
            <div class="katroriProd">
                <div class="infoProd">
                    <h3 class="titulliProd">KV FERIZAJ - KV DRITA</h3>
                    <div class="cmimiProd">2 - 3</div>
                    <button class="bliTani" 
                        data-ekipet="KV FERIZAJ - KV DRITA" data-data="1 Dhjetor 2024" data-ora="19:00" 
                        data-salla="Salla '1 Tetori', Prishtinë" data-ylli="Erion Murseli"
                        data-setet="25-22, 25-20, 19-25, 21-25, 13-15">Detajet</button>
                </div>
            </div>
        </div>
    </section>

    <div class="popUp" id="Nndeshja">
        <div class="popUp-permbajtje">
            <div class="mbyllPopUp" id="mbyllNdeshjen">&times;</div>
            <div class="popUp-detaje">
                <h2 id="mEkipet"></h2>
                <div class="info-grid">
                    <p><strong>Data:</strong> <span id="mData"></span></p>
                    <p><strong>Ora:</strong> <span id="mOra"></span></p>
                    <p><strong>Salla:</strong> <span id="mSalla"></span></p>
                    <p><strong>Ylli:</strong> <span id="mYlli"></span></p>
                </div>
                <h4>Rezultati sipas seteve:</h4>
                <table class="tabela-setet">
                    <tr><th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th></tr>
                    <tr><td id="s1"></td><td id="s2"></td><td id="s3"></td><td id="s4"></td><td id="s5"></td></tr>
                </table>
            </div>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
    <script src="../Functions/rezultatet.js"></script>
    <script src="../Functions/homepagejs.js"></script>
</body>
</html>