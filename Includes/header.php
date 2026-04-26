<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_COOKIE['kv_visited'])) {
    setcookie('kv_visited', '1', time() + 30 * 24 * 3600, '/');
}
?>
<header>
    <a href="../Pages/homepage.php">
        <img src="../images/logo-drita.png" alt="Logo">
    </a>

    <nav class="nav-links" id="navLinks">
        <a href="../Pages/homepage.php">Kryefaqja</a>
        <a href="../Pages/Historia.php">Historia</a>
        <a href="../Pages/stafi.php">Stafi</a>
        <a href="../Pages/lojtaret.php">Lojtarët</a>
        <a href="../Pages/kampiveror.php">Kampi veror</a>
        <a href="../Pages/tiketa.php">Tiketa</a>
        <a href="../Pages/rezultatet.php">Rezultate</a>
        <a href="../Pages/shop.php">Dyqani</a>
        <a href="../Pages/sponsors.php">Sponzorët</a>

        <?php if (isset($_SESSION['user'])): ?>
            <span style="color:#FFD700;font-weight:bold;">
                👤 <?= htmlspecialchars($_SESSION['user']['name']) ?>
            </span>
            
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="../Pages/admin-dashboard.php" style="color:#FFD700;">⚙ Dashboard</a>
            <?php elseif ($_SESSION['user']['role'] === 'fan'): ?>
                <a href="../Pages/fan-dashboard.php" style="color:#FFD700;">⭐ Dashboard</a>
            <?php else: ?>
                <a href="../Pages/dashboard.php" style="color:#FFD700;">📊 Dashboard</a>
            <?php endif; ?>
            
            <a href="../Pages/logout.php">Logout</a>
        <?php else: ?>
            <a href="../Pages/login.php">Login</a>
        <?php endif; ?>
    </nav>

    <div class="menu" id="menu">
        <div class="line1"></div>
        <div class="line2"></div>
        <div class="line3"></div>
    </div>
</header>