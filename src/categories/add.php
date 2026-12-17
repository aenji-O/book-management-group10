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
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Category</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Add Category</h1>

  <?php if ($message): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="name">Category name</label>
      <input type="text" id="name" name="name" maxlength="100" required>
    </div>
    <button type="submit" class="btn">Add Category</button>
  </form>

  <p><a href="list.php">Back to categories</a></p>
</body>
</html>