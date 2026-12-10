<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->escape($title ?? 'Учебный магазин') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="brand">
                <img src="/assets/shop-logo.svg" alt="Логотип" class="brand-logo">
                <span>Учебный магазин</span>
            </a>
            <nav class="main-nav">
                <a href="/">Главная</a>
                <a href="/catalog">Каталог</a>
                <a href="/cart" class="cart-nav-link">
                    Корзина <span class="cart-badge"><?= (int)($cartCount ?? 0) ?></span>
                </a>
                <a href="/about">О проекте</a>
            </nav>
        </div>
    </header>

    <main class="container main-content">
        <?php if (!empty($flashes)): ?>
            <div class="flash-container">
                <?php foreach ($flashes as $flash): ?>
                    <div class="flash flash-<?= $this->escape($flash['type'] ?? 'info') ?>">
                        <?= $this->escape($flash['message'] ?? '') ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Учебный магазин — Практическая работа №9 (PHP MVC + Session Cart)</p>
        </div>
    </footer>
</body>
</html>
