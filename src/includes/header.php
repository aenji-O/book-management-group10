<?php
$activePage = $activePage ?? '';
$pageTitle = $pageTitle ?? 'Book Management System';
$navigation = [
    'home' => ['Home', '/index.php'],
    'books' => ['Books', '/books/list.php'],
    'add-book' => ['Add book', '/books/add.php'],
    'categories' => ['Categories', '/categories/list.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> - Book Management System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="/index.php">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span class="brand-copy">
                    <strong>Book Management</strong>
                    <small>Group 10 Library</small>
                </span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <?php foreach ($navigation as $key => [$label, $url]): ?>
                    <a class="nav-link<?= $activePage === $key ? ' active' : '' ?>"
                       href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                       <?= $activePage === $key ? 'aria-current="page"' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
