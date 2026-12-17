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

        header('Location: /books/list.php?msg=added');
        exit;
    }
}

$activePage = 'add-book';
$pageTitle = 'Add a book';
require __DIR__ . '/../includes/header.php';
?>
<main class="page-shell">
    <div class="page-heading">
        <div>
            <p class="eyebrow eyebrow-dark">GROW YOUR COLLECTION</p>
            <h1>Add a new book</h1>
            <p>Enter the book details below to add it to your library.</p>
        </div>
        <a class="back-link" href="/books/list.php">&larr; Back to books</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="form-card" method="POST" action="">
        <div class="form-grid">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (($_POST['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="year_published">Year published</label>
                <input type="number" id="year_published" name="year_published" min="1000" max="<?= (int)date('Y') ?>" value="<?= htmlspecialchars($_POST['year_published'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="0" value="<?= htmlspecialchars($_POST['quantity'] ?? '1') ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Save book</button>
            <a href="/books/list.php" class="back-link">Cancel</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
