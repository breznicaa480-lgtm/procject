<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$itemCount = (int)$pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
$categoryCount = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$recentItems = $pdo->query('SELECT mi.name, mi.price, c.name AS category FROM menu_items mi JOIN categories c ON c.id = mi.category_id ORDER BY mi.id DESC LIMIT 5')->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Dashboard</h1>
<p class="page-lead">Përmbledhje e menusë së restorantit.</p>
<div class="stats-grid">
    <div class="stat-card"><span>Artikuj gjithsej</span><strong><?= $itemCount ?></strong><small>Produkte në menu</small></div>
    <div class="stat-card"><span>Kategori</span><strong><?= $categoryCount ?></strong><small>Kategori aktive</small></div>
    <div class="stat-card"><span>Administratorë</span><strong><?= $adminCount ?></strong><small>Llogari në sistem</small></div>
</div>
<section class="panel">
    <div class="panel-heading"><div><h2>Artikujt e fundit</h2><p>Produktet e shtuara së fundmi</p></div><a class="primary-button" href="add-item.php">+ Shto artikull</a></div>
    <div class="table-wrap"><table><thead><tr><th>Emri</th><th>Kategoria</th><th>Çmimi</th></tr></thead><tbody>
    <?php foreach ($recentItems as $item): ?>
        <tr><td><?= e($item['name']) ?></td><td><?= e($item['category']) ?></td><td><?= number_format((float)$item['price'], 2) ?> €</td></tr>
    <?php endforeach; ?>
    <?php if (!$recentItems): ?><tr><td colspan="3">Nuk ka artikuj ende.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>