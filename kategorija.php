<?php
require_once 'connect.php';
require_once 'functions.php';

$category = $_GET['category'] ?? '';

if (!is_string($category) || !category_is_valid($category)) {
    http_response_code(404);
    $pageTitle = 'Kategorija nije pronađena';
    $activeNav = '';
    require 'header.php';
    echo '<main class="main-content"><section class="not-found"><h1>Kategorija nije pronađena</h1><p>Odaberi kategoriju iz navigacije.</p></section></main>';
    require 'footer.php';
    mysqli_close($dbc);
    exit;
}

$pageTitle = category_label($category) . ' - Newsweek';
$activeNav = $category;
$articles = fetch_articles_by_category($dbc, $category);

require 'header.php';
?>
<main class="main-content">
    <section class="news-section category-page" aria-labelledby="category-title">
        <h1 id="category-title" class="section-title"><?= h(category_label($category)) ?></h1>
        <?php if ($articles): ?>
            <div class="cards-grid">
                <?php foreach ($articles as $article): ?>
                    <article class="news-card">
                        <a class="news-card-image" href="clanak.php?id=<?= (int) $article['id'] ?>">
                            <img src="<?= h(article_image_url($article['slika'])) ?>" alt="<?= h($article['naslov']) ?>">
                        </a>
                        <h2><a href="clanak.php?id=<?= (int) $article['id'] ?>"><?= h($article['naslov']) ?></a></h2>
                        <p class="card-summary"><?= h($article['sazetak']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty-message">Trenutačno nema objavljenih vijesti.</p>
        <?php endif; ?>
    </section>
</main>
<?php
mysqli_close($dbc);
require 'footer.php';
