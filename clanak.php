<?php
require_once 'connect.php';
require_once 'functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$article = $id ? fetch_article($dbc, $id) : null;

if ($article === null) {
    http_response_code(404);
    $pageTitle = 'Članak nije pronađen';
    $activeNav = '';
    require 'header.php';
    echo '<main class="main-content"><section class="not-found"><h1>Članak nije pronađen</h1><p>Vijest koju tražiš ne postoji ili je uklonjena.</p></section></main>';
    require 'footer.php';
    mysqli_close($dbc);
    exit;
}

$pageTitle = $article['naslov'] . ' - Newsweek';
$activeNav = $article['kategorija'];

require 'header.php';
?>
<main class="main-content article-page">
    <article class="article-detail">
        <p class="article-category"><?= h(category_label($article['kategorija'])) ?></p>
        <h1><?= h($article['naslov']) ?></h1>
        <div class="article-meta">
            <span>Autor: <?= h($article['autor']) ?></span>
            <span>Objavljeno: <?= h(format_date($article['datum'])) ?></span>
        </div>
        <figure class="article-hero">
            <img src="<?= h(article_image_url($article['slika'])) ?>" alt="<?= h($article['naslov']) ?>">
        </figure>
        <p class="article-lead"><?= h($article['sazetak']) ?></p>
        <div class="article-body">
            <?= nl2br(h($article['tekst'])) ?>
        </div>
    </article>
</main>
<?php
mysqli_close($dbc);
require 'footer.php';
