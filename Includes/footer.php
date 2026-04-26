<footer class="footer">
    <div class="container">
        <div class="footer-col logo-col">
            <img src="../images/logo-drita.png" class="logo" alt="Klubi Drita">
            <p>Klubi Drita është një klub profesionist volejbolli me qendër në Gjilan Kosovë.</p>
            <div class="social">
                <a href="https://www.facebook.com/kvdrita.m">
                    <img src="../images/facebook.png" alt="Facebook">
                </a>
                <a href="https://www.instagram.com/kvdrita.m/">
                    <img src="../images/instagram.png" alt="Instagram">
                </a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Lidhjet e Shpejta</h3>
            <ul>
                <li><a href="../Pages/homepage.php">Kryefaqja</a></li>
                <li><a href="../Pages/Historia.php">Historia</a></li>
                <li><a href="../Pages/stafi.php">Stafi</a></li>
                <li><a href="../Pages/lojtaret.php">Lojtarët</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Faqe të tjera</h3>
            <ul>
                <li><a href="../Pages/kampiveror.php">Kampi veror</a></li>
                <li><a href="../Pages/rezultatet.php">Rezultate</a></li>
                <li><a href="../Pages/shop.php">Dyqani</a></li>
                <li><a href="../Pages/tiketa.php">Tiketa</a></li>
            </ul>
        </div>

        <div class="footer-col kontakt">
            <h3>Kontakti</h3>
            <p>📍 Palestra sportive - Gjilan<br>Gjilan / Kosovë</p>
            <p>📞 +383 49 150 014</p>
            <p>✉️ klubidrita@gmail.com</p>
        </div>
    </div>

    <div class="bottom-text">
        Copyright © 2024. All rights reserved.
    </div>
</footer>

<?php if (isset($extraJs)): ?>
    <?php foreach ($extraJs as $js): ?>
        <script src="../Functions/<?= $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
<script src="../Functions/homepagejs.js"></script>
</body>
</html>