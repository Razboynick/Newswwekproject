<?php
require_once 'connect.php';
require_once 'functions.php';

$pageTitle = 'Newsweek - naslovnica';
$activeNav = 'home';

require 'header.php';
?>
<main class="main-content" id="sadrzaj">
    <?php foreach (categories() as $slug => $label): ?>
        <?php $articles = fetch_articles_by_category($dbc, $slug, 3); ?>
        <section class="news-section" aria-labelledby="section-<?= h($slug) ?>">
            <h1 id="section-<?= h($slug) ?>" class="section-title"><?= h($label) ?></h1>

            <?php if ($articles): ?>
                <div class="cards-grid">
                    <?php foreach ($articles as $article): ?>
                        <article class="news-card">
                            <a class="news-card-image" href="clanak.php?id=<?= (int) $article['id'] ?>">
                                <img src="<?= h(article_image_url($article['slika'])) ?>" alt="<?= h($article['naslov']) ?>">
                            </a>
                            <h2>
                                <a href="clanak.php?id=<?= (int) $article['id'] ?>"><?= h($article['naslov']) ?></a>
                            </h2>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="empty-message">Za ovu kategoriju još nema objavljenih vijesti.</p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>
<?php
mysqli_close($dbc);
require 'footer.php';
