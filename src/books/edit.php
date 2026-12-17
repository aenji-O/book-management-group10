<?php
require_once __DIR__ . '/../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: /index.php');
    exit;
}

$errors = [];

// Fetch categories
$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing book
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([':id' => $id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: /index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $year_published = filter_input(INPUT_POST, 'year_published', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if ($title === '' || $author === '' || $isbn === '') {
        $errors[] = 'Title, author, and ISBN are required.';
    }
    if (!$category_id) {
        $errors[] = 'Please select a valid category.';
    }
    if (!$year_published || $year_published < 1000 || $year_published > (int)date('Y')) {
        $errors[] = 'Please enter a valid publication year.';
    }
    if ($quantity === false || $quantity < 0) {
        $errors[] = 'Quantity must be 0 or greater.';
    }

    if (empty($errors)) {
        $sql = "UPDATE books 
                SET title = :title, 
                    author = :author, 
                    isbn = :isbn, 
                    category_id = :category_id, 
                    year_published = :year_published, 
                    quantity = :quantity 
                WHERE id = :id";
        $updateStmt = $pdo->prepare($sql);
        $updateStmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':isbn' => $isbn,
            ':category_id' => $category_id,
            ':year_published' => $year_published,
            ':quantity' => $quantity,
            ':id' => $id,
        ]);

        header('Location: /index.php?msg=updated');
        exit;
    }

    // Keep submitted values on error
    $book = array_merge($book, $_POST);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Book</h1>
        <p><a href="/index.php">&larr; Back to Book List</a></p>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Title:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>

            <label>Author:</label>
            <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>

            <label>ISBN:</label>
            <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>" required>

            <label>Category:</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($book['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Year Published:</label>
            <input type="number" name="year_published" value="<?= htmlspecialchars($book['year_published']) ?>" required>

            <label>Quantity:</label>
            <input type="number" name="quantity" min="0" value="<?= htmlspecialchars($book['quantity']) ?>" required>

            <button type="submit">Update Book</button>
        </form>
    </div>
</body>
</html>
