<?php
require_once __DIR__ . '/../config/db.php';

// Search and filter inputs
$search   = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';

// Categories for the dropdown
$catStmt = $pdo->prepare("SELECT id, name FROM categories ORDER BY name");
$catStmt->execute();
$categories = $catStmt->fetchAll();

// Build the book query (prepared statement, values never go into the SQL string)
$sql = "
    SELECT 
        books.id,
        books.title,
        books.author,
        books.isbn,
        categories.name AS category_name,
        books.year_published,
        books.quantity,
        books.created_at
    FROM books
    LEFT JOIN categories ON books.category_id = categories.id
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $sql .= " AND (books.title LIKE :search_title OR books.author LIKE :search_author)";
    $params[':search_title']  = '%' . $search . '%';
    $params[':search_author'] = '%' . $search . '%';
}

if ($category !== '') {
    $sql .= " AND books.category_id = :category_id";
    $params[':category_id'] = (int)$category;
}

$sql .= " ORDER BY books.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$isFiltering = ($search !== '' || $category !== '');
$activePage = 'books';
$pageTitle = 'Books';
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
    <main class="page-shell">
        <div class="page-heading">
            <div>
                <p class="eyebrow eyebrow-dark">YOUR COLLECTION</p>
                <h1>Books</h1>
                <p>Search your library and keep every title up to date.</p>
            </div>
            <a href="add.php" class="btn">+ Add a book</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success" role="status">Book deleted successfully.</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
            <div class="alert alert-success" role="status">Book added successfully.</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
            <div class="alert alert-success" role="status">Book updated successfully.</div>
        <?php endif; ?>

        <section class="panel" aria-label="Book collection">
        <form method="GET" class="search-form" role="search">
            <input type="text" name="search" placeholder="Search title or author"
                   aria-label="Search title or author" value="<?= htmlspecialchars($search) ?>">

            <select name="category" aria-label="Filter by category">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"
                        <?= ((string)$category === (string)$cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn">Search</button>
            <?php if ($isFiltering): ?>
                <a href="list.php" class="btn btn-clear">Clear</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td class="table-empty" colspan="7">
                            <?= $isFiltering
                                ? 'No books match your search.'
                                : 'Your collection is empty. Add a book to get started.' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><?= htmlspecialchars($book['isbn']) ?></td>
                            <td><?= htmlspecialchars($book['category_name'] ?? 'Uncategorized') ?></td>
                            <td><?= htmlspecialchars($book['year_published']) ?></td>
                            <td><?= (int)$book['quantity'] ?></td>
                            <td class="table-actions">
                                <a href="edit.php?id=<?= (int)$book['id'] ?>" class="btn">Edit</a>
                                <form action="delete.php" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete &quot;<?= htmlspecialchars(addslashes($book['title'])) ?>&quot;?');">
                                    <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
        </section>
    </main>
<?php require __DIR__ . '/../includes/footer.php'; ?>