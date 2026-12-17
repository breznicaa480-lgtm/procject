<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id = FILTER_VALIDATE_INT;
$item = ['name' => '', 'description' => '', 'price' => '', 'category_id' => ''];
$editing = false;

if ($editing) {
    $itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$itemId) { flash('Artikulli nuk u gjet.', 'error'); redirect('menu-items.php'); }
    $stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = ?');
    $stmt->execute([$itemId]);
    $item = $stmt->fetch();
    if (!$item) { flash('Artikulli nuk u gjet.', 'error'); redirect('menu-items.php'); }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priceInput = trim($_POST['price'] ?? '');
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    if ($name === '' || !$categoryId || !is_numeric($priceInput) || (float)$priceInput < 0 || !preg_match('/^\d{1,6}(\.\d{1,2})?$/', $priceInput)) {
        $error = 'Plotësoni fushat saktë. Emri nuk mund të jetë bosh dhe çmimi duhet të jetë pozitiv ose zero (maksimumi 2 decimale).';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $check->execute([$categoryId]);
        if (!(int)$check->fetchColumn()) {
            $error = 'Zgjidhni një kategori valide.';
        } else {
            if ($editing) {
                $stmt = $pdo->prepare('UPDATE menu_items SET category_id=?, name=?, description=?, price=? WHERE id=?');
                $stmt->execute([$categoryId, $name, $description, $priceInput, $itemId]);
                flash('Artikulli u ndryshua me sukses.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price) VALUES (?, ?, ?, ?)');
                $stmt->execute([$categoryId, $name, $description, $priceInput]);
                flash('Artikulli u shtua me sukses.');
            }
            redirect('menu-items.php');
        }
    }
    $item = ['name'=>$name, 'description'=>$description, 'price'=>$priceInput, 'category_id'=>$categoryId];
}

$pageTitle = $editing ? 'Edito artikullin' : 'Shto artikull';
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title"><?= $editing ? 'Edito artikullin' : 'Shto artikull të ri' ?></h1>
<p class="page-lead">Plotësoni të dhënat e produktit.</p>
<section class="panel form-panel">
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <?php if (!$categories): ?><div class="alert error">Së pari krijoni një kategori te seksioni Kategoritë.</div><?php endif; ?>
    <form method="post" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="name">Emri i artikullit</label>
        <input id="name" name="name" value="<?= e($item['name']) ?>" required maxlength="150">
        <label for="description">Përshkrimi</label>
        <textarea id="description" name="description" rows="4" maxlength="500"><?= e($item['description']) ?></textarea>
        <div class="form-row">
            <div><label for="price">Çmimi (€)</label><input id="price" name="price" type="number" min="0" max="999999.99" step="0.01" value="<?= e((string)$item['price']) ?>" required></div>
            <div><label for="category_id">Kategoria</label><select id="category_id" name="category_id" required><option value="">Zgjidh kategorinë</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (string)$item['category_id'] === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-actions"><a class="secondary-button" href="menu-items.php">Anulo</a><button class="primary-button" type="submit" <?= !$categories ? 'disabled' : '' ?>><?= $editing ? 'Ruaj ndryshimet' : 'Shto artikull' ?></button></div>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>