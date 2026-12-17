<?php
require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare("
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
    ORDER BY books.created_at DESC
");
$stmt->execute();
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book List - Book Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Book Management System</h1>
        <nav>
            <a href="../index.php">Home</a>
            <a href="list.php">Books</a>
            <a href="add.php">Add Book</a>
            <a href="../categories/index.php">Categories</a>
        </nav>
    </header>

    <main>
        <h2>All Books</h2>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <p class="success">Book deleted successfully.</p>
        <?php endif; ?>

        <p><a href="add.php" class="btn">+ Add New Book</a></p>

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
                        <td colspan="7">No books found in the database.</td>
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
                            <td>
                                <a href="edit.php?id=<?= (int)$book['id'] ?>" class="btn">Edit</a>
                                <form action="delete.php" method="POST" style="display:inline;"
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
    </main>
</body>
</html>