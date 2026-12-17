<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$items = $pdo->query('SELECT mi.*, c.name AS category_name FROM menu_items mi JOIN categories c ON c.id = mi.category_id ORDER BY mi.id DESC')->fetchAll();
$pageTitle = 'Artikujt';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading-row"><div><h1 class="page-title">Artikujt e menusë</h1><p class="page-lead">Menaxhoni produktet që shfaqen në faqen publike.</p></div><a class="primary-button" href="add-item.php">+ Shto artikull</a></div>
<section class="panel">
    <div class="table-wrap"><table><thead><tr><th>Emri</th><th>Kategoria</th><th>Përshkrimi</th><th>Çmimi</th><th>Veprimet</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?>
    <tr><td><strong><?= e($item['name']) ?></strong></td><td><?= e($item['category_name']) ?></td><td class="description-cell"><?= e($item['description']) ?></td><td><?= number_format((float)$item['price'], 2) ?> €</td><td><div class="action-group"><a class="small-button" href="edit-item.php?id=<?= (int)$item['id'] ?>">Edito</a><form method="post" action="delete-item.php" onsubmit="return confirm('A jeni të sigurt që dëshironi ta fshini këtë artikull?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="danger-button" type="submit">Fshi</button></form></div></td></tr>
    <?php endforeach; ?>
    <?php if (!$items): ?><tr><td colspan="5">Nuk ka artikuj. Shtoni artikullin e parë.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>