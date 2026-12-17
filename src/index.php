<?php
$activePage = 'home';
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<main class="page-shell home-page">
    <section class="home-hero">
        <p class="eyebrow">YOUR LIBRARY, IN ONE PLACE</p>
        <h1>Every book has a place.<br>Every story is ready to find.</h1>
        <p class="hero-copy">
            Keep your collection organized, discover what you have, and make room for the next great read.
        </p>
        <div class="hero-actions">
            <a class="btn btn-light" href="/books/list.php">Browse your books <span aria-hidden="true">&rarr;</span></a>
            <a class="btn btn-outline-light" href="/books/add.php">Add a book</a>
        </div>
        <div class="hero-decoration" aria-hidden="true">
            <span class="book-shape book-shape-one"></span>
            <span class="book-shape book-shape-two"></span>
            <span class="book-shape book-shape-three"></span>
        </div>
    </section>

    <section class="home-intro" aria-labelledby="getting-started-title">
        <div>
            <p class="eyebrow eyebrow-dark">SIMPLE LIBRARY MANAGEMENT</p>
            <h2 id="getting-started-title">Make your collection work for you</h2>
            <p>Search your books, keep details up to date, and organize everything into categories.</p>
        </div>
    </section>

    <section class="feature-grid" aria-label="Library tools">
        <a class="feature-card" href="/books/list.php">
            <span class="feature-icon" aria-hidden="true">&#128218;</span>
            <span class="feature-title">Your books</span>
            <span class="feature-copy">Browse, search, and manage the books in your collection.</span>
            <span class="feature-link">View book list <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="feature-card" href="/books/add.php">
            <span class="feature-icon feature-icon-green" aria-hidden="true">+</span>
            <span class="feature-title">Add a book</span>
            <span class="feature-copy">Save a new title with its author, category, and details.</span>
            <span class="feature-link">Add to collection <span aria-hidden="true">&rarr;</span></span>
        </a>
        <a class="feature-card" href="/categories/list.php">
            <span class="feature-icon feature-icon-gold" aria-hidden="true">&#9776;</span>
            <span class="feature-title">Categories</span>
            <span class="feature-copy">Keep related reads together with your library categories.</span>
            <span class="feature-link">Explore categories <span aria-hidden="true">&rarr;</span></span>
        </a>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
