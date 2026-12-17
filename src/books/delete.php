<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    header("Location: list.php?msg=deleted");
    exit;
}

// Fallback confirmation page if accessed via GET (?id=...)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: list.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, title, author FROM books WHERE id = :id");
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: list.php");
    exit;
}
?>
<?php
$activePage = 'books';
$pageTitle = 'Delete book';
require __DIR__ . '/../includes/header.php';
?>
    <main class="page-shell">
        <div class="page-heading">
            <div>
                <p class="eyebrow eyebrow-dark">YOUR COLLECTION</p>
                <h1>Confirm delete</h1>
            </div>
        </div>

        <section class="panel">
        <p>Are you sure you want to delete <strong><?= htmlspecialchars($book['title']) ?></strong> by <?= htmlspecialchars($book['author']) ?>?</p>

        <form action="delete.php" method="POST">
            <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <a href="list.php" class="btn">Cancel</a>
        </form>
        </section>
    </main>
<?php require __DIR__ . '/../includes/footer.php'; ?>