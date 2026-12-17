<?php
require __DIR__ . '/../config/db.php';

$stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
$activePage = 'categories';
$pageTitle = 'Categories';
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<main class="page-shell">
    <div class="page-heading">
        <div>
            <p class="eyebrow eyebrow-dark">ORGANIZE YOUR LIBRARY</p>
            <h1>Categories</h1>
            <p>Group books by subject or genre to make them easier to find.</p>
        </div>
        <a class="btn" href="add.php">+ Add category</a>
    </div>

    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success" role="status">Category added successfully.</div>
    <?php endif; ?>

    <section class="panel" aria-label="Book categories">
        <p class="table-meta">Total categories: <?= count($categories) ?></p>
        <?php if (count($categories) === 0): ?>
            <p class="table-empty">No categories yet. Add one to start organizing your books.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th scope="col">ID</th><th scope="col">Category name</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?= (int) $c['id'] ?></td>
                                <td><?= htmlspecialchars($c['name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>