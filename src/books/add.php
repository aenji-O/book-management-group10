<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];

// Fetch categories for dropdown
$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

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
        $sql = "INSERT INTO books (title, author, isbn, category_id, year_published, quantity) 
                VALUES (:title, :author, :isbn, :category_id, :year_published, :quantity)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':isbn' => $isbn,
            ':category_id' => $category_id,
            ':year_published' => $year_published,
            ':quantity' => $quantity,
        ]);

        header('Location: /index.php?msg=added');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Add New Book</h1>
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
            <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>

            <label>Author:</label>
            <input type="text" name="author" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>" required>

            <label>ISBN:</label>
            <input type="text" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>" required>

            <label>Category:</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Year Published:</label>
            <input type="number" name="year_published" value="<?= htmlspecialchars($_POST['year_published'] ?? '') ?>" required>

            <label>Quantity:</label>
            <input type="number" name="quantity" min="0" value="<?= htmlspecialchars($_POST['quantity'] ?? '1') ?>" required>

            <button type="submit">Save Book</button>
        </form>
    </div>
</body>
</html>
