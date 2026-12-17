<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$categories = $pdo->query("
    SELECT c.id, c.name,
           mi.id AS item_id, mi.name AS item_name,
           mi.description, mi.price
    FROM categories c
    LEFT JOIN menu_items mi ON mi.category_id = c.id
    ORDER BY c.id, mi.name
")->fetchAll();

$menu = [];
foreach ($categories as $row) {
    $id = (int)$row['id'];
    if (!isset($menu[$id])) {
        $menu[$id] = ['name' => $row['name'], 'items' => []];
    }
    if ($row['item_id'] !== null) {
        $menu[$id]['items'][] = $row;
    }
}
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(RESTAURANT_NAME) ?> | Menuja</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php"><?= e(RESTAURANT_NAME) ?></a>
    <nav><a href="#menu">Menuja</a><a class="nav-admin" href="admin/login.php">Admin</a></nav>
</header>
<main>
    <section class="hero">
        <p class="eyebrow">MIRË SE VINI</p>
        <h1>Shije që mbahen mend.</h1>
        <p>Zbuloni menunë tonë dhe gjeni pjatën tuaj të preferuar.</p>
        <a class="button button-light" href="#menu">Shiko menunë</a>
    </section>
    <section class="menu-section" id="menu">
        <div class="section-heading">
            <p class="eyebrow">E PËRGATITUR ME KUJDES</p>
            <h2>Menuja jonë</h2>
            <p>Produkte të freskëta, shije të veçanta dhe çmime të qarta.</p>
        </div>
        <div class="category-nav">
            <?php foreach ($menu as $id => $category): ?>
                <a href="#category-<?= $id ?>"><?= e($category['name']) ?></a>
            <?php endforeach; ?>
        </div>
        <?php if (!$menu): ?>
            <p class="empty-state">Menuja do të publikohet së shpejti.</p>
        <?php endif; ?>
        <?php foreach ($menu as $id => $category): ?>
            <section class="category-block" id="category-<?= $id ?>">
                <h3><?= e($category['name']) ?></h3>
                <div class="product-grid">
                    <?php foreach ($category['items'] as $item): ?>
                        <article class="product-card">
                            <div class="product-icon">✦</div>
                            <div class="product-content">
                                <div class="product-title">
                                    <h4><?= e($item['item_name']) ?></h4>
                                    <span class="price"><?= number_format((float)$item['price'], 2) ?> €</span>
                                </div>
                                <p><?= e($item['description'] ?? '') ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php if (!$category['items']): ?>
                        <p class="muted">Nuk ka ende artikuj në këtë kategori.</p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </section>
</main>
<footer class="site-footer">© <?= date('Y') ?> <?= e(RESTAURANT_NAME) ?>. Të gjitha të drejtat e rezervuara.</footer>
</body>
</html>