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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Book - Book Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Book Management System</h1>
        <nav>
            <a href="../index.php">Home</a>
            <a href="list.php">Books</a>
        </nav>
    </header>

    <main>
        <h2>Confirm Delete Book</h2>
        <p>Are you sure you want to delete <strong><?= htmlspecialchars($book['title']) ?></strong> by <?= htmlspecialchars($book['author']) ?>?</p>

        <form action="delete.php" method="POST">
            <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <a href="list.php" class="btn">Cancel</a>
        </form>
    </main>
</body>
</html>