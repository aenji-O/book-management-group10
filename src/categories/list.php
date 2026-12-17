<?php
require __DIR__ . '/../config/db.php';

$stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Categories</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Categories</h1>
  <?php if (isset($_GET['added'])): ?>
    <p>Category added successfully.</p>
  <?php endif; ?>
  <p><a href="add.php">Add category</a> | <a href="../index.php">Home</a></p>

  <?php if (count($categories) === 0): ?>
    <p>No categories yet.</p>
  <?php else: ?>
    <p>Total categories: <?= count($categories) ?></p>
    <table border="1" cellpadding="6">
      <tr><th>ID</th><th>Name</th></tr>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td><?= (int) $c['id'] ?></td>
          <td><?= htmlspecialchars($c['name']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>