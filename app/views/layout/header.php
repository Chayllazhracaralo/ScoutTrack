<header class="nav-header">
    <div class="nav-left">
        <img src="../public/assets/<?= $web['Logo'] ?>" class="nav-photo">
        <div>
            <h1><?= $web['NamaWeb'] ?></h1>
            <p><?= $web['Slogan'] ?></p>
            <small><?= $web['Lokasi'] ?></small>
        </div>
    </div>

    <!-- MENU DESKTOP -->
    <?php if (isset($_SESSION['user'])): ?>
    <nav class="nav-menu" id="desktopMenu">

        <?php if (isset($menu) && $menu->num_rows > 0): ?>
            <?php while ($m = $menu->fetch_assoc()): ?>
                <a href="index.php?url=<?= $m['Url'] ?>">
                    <?= $m['NamaMenu'] ?>
                </a>
            <?php endwhile; ?>
        <?php endif; ?>

        <!-- PROFILE -->
        <div class="profile-area" onclick="toggleProfile()">
            <span><?= $_SESSION['user']['Username'] ?></span>
            <span class="arrow">▼</span>

            <div class="profile-dropdown" id="profileBox">
                <div class="profile-info">
                    <?= ucfirst($_SESSION['user']['Role']) ?>
                </div>
                <a class="profile-logout" href="index.php?url=login/logout">
                    Logout
                </a>
            </div>
        </div>

    </nav>

    <!-- BURGER (MOBILE) -->
    <div class="burger-wrapper">
        <div class="burger" id="burger">☰</div>
        <div class="burger-dropdown" id="burgerDropdown"></div>
    </div>
    <?php endif; ?>
</header>
