<?php
require __DIR__ . '/../config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $message = 'Category name is required.';
    } else {
        $check = $pdo->prepare('SELECT id FROM categories WHERE name = ?');
        $check->execute([$name]);

        if ($check->fetch()) {
            $message = 'That category already exists.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->execute([$name]);
            header('Location: list.php?added=1');
            exit;
        }
    }
}
?>
<?php
$activePage = 'categories';
$pageTitle = 'Add a category';
require __DIR__ . '/../includes/header.php';
?>
<main class="page-shell">
    <div class="page-heading">
        <div>
            <p class="eyebrow eyebrow-dark">ORGANIZE YOUR LIBRARY</p>
            <h1>Add a category</h1>
            <p>Create a category to group related books together.</p>
        </div>
        <a class="back-link" href="list.php">&larr; Back to categories</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form class="form-card" method="post">
        <div class="form-group">
            <label for="name">Category name</label>
            <input type="text" id="name" name="name" maxlength="100" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Add category</button>
            <a class="back-link" href="list.php">Cancel</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>