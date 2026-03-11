<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="<?php echo SITE_ROOT ?>css/layout.css">

    <title>BestPlaces</title>

</head>

<body>
    <header>
        <nav class="header">
            <div class="logo">BestPlaces</div>
            <div class="links">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 'home'; // Alapértelmezett érték

                require_once SERVER_ROOT . 'include/Menu.php'; // A megfelelő elérési út a Menu osztályhoz

                echo Menu::getMenu(array($page, "")); // Dinamikusan generált menü
                ?>
            </div>
            <?php if (isset($_SESSION['username'])): ?>
                <div class="user">
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </div>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <?php include($contentPage); ?>
    </main>
    <footer>
        <p>© BestPlaces</p>
    </footer>
</body>

</html>