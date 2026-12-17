<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            flash('Emri i kategorisë është i detyrueshëm.', 'error');
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->execute([$name]);
            flash('Kategoria u shtua me sukses.');
        }
    } elseif ($action === 'edit') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $name = trim($_POST['name'] ?? '');
        if (!$id || $name === '') {
            flash('Të dhënat nuk janë valide.', 'error');
        } else {
            $stmt = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
            $stmt->execute([$name, $id]);
            flash('Kategoria u ndryshua.');
        }
    } elseif ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $check = $pdo->prepare('SELECT COUNT(*) FROM menu_items WHERE category_id = ?');
        $check->execute([$id]);
        if (!$id || (int)$check->fetchColumn() > 0) {
            flash('Kjo kategori ka artikuj. Zhvendosni ose fshini artikujt para fshirjes.', 'error');
        } else {
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
            $stmt->execute([$id]);
            flash('Kategoria u fshi.');
        }
    }
    redirect('categories.php');
}

$categories = $pdo->query('SELECT c.id, c.name, COUNT(mi.id) AS item_count FROM categories c LEFT JOIN menu_items mi ON mi.category_id = c.id GROUP BY c.id ORDER BY c.name')->fetchAll();
$pageTitle = 'Kategoritë';
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Kategoritë</h1>
<p class="page-lead">Shtoni dhe menaxhoni kategoritë e menusë.</p>
<section class="panel compact-panel">
    <h2>Shto kategori të re</h2>
    <form class="inline-form" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="add">
        <input name="name" placeholder="Emri i kategorisë" required maxlength="100">
        <button class="primary-button" type="submit">Shto kategori</button>
    </form>
</section>
<section class="panel">
    <h2>Lista e kategorive</h2>
    <div class="table-wrap"><table><thead><tr><th>Kategoria</th><th>Artikuj</th><th>Ndrysho emrin</th><th>Veprimi</th></tr></thead><tbody>
    <?php foreach ($categories as $category): ?>
    <tr>
        <td><strong><?= e($category['name']) ?></strong></td><td><?= (int)$category['item_count'] ?></td>
        <td><form class="table-edit-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= (int)$category['id'] ?>"><input name="name" value="<?= e($category['name']) ?>" required><button class="small-button" type="submit">Ruaj</button></form></td>
        <td><form method="post" onsubmit="return confirm('A dëshironi ta fshini këtë kategori?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$category['id'] ?>"><button class="danger-button" type="submit">Fshi</button></form></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$categories): ?><tr><td colspan="4">Nuk ka kategori.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>