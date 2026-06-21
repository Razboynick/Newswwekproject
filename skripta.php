<?php
require_once 'connect.php';
require_once 'functions.php';

$pageTitle = 'Pregled unesene vijesti - Newsweek';
$activeNav = 'submit';
$error = '';
$article = null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: unos.php');
    exit;
}

try {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $about = trim($_POST['about'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? '';
    $archive = isset($_POST['archive']) ? 1 : 0;

    if ($title === '' || $author === '' || $about === '' || $content === '') {
        throw new RuntimeException('Sva tekstualna polja moraju biti ispunjena.');
    }

    if (!is_string($category) || !category_is_valid($category)) {
        throw new RuntimeException('Odabrana kategorija nije ispravna.');
    }

    $image = upload_image($_FILES['pphoto'] ?? []);

    if ($image === null) {
        throw new RuntimeException('Potrebno je odabrati sliku.');
    }

    $date = date('Y-m-d');
    $stmt = mysqli_prepare(
        $dbc,
        'INSERT INTO vijesti (datum, autor, naslov, sazetak, tekst, slika, kategorija, arhiva)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    mysqli_stmt_bind_param(
        $stmt,
        'sssssssi',
        $date,
        $author,
        $title,
        $about,
        $content,
        $image,
        $category,
        $archive
    );
    mysqli_stmt_execute($stmt);
    $id = mysqli_insert_id($dbc);
    mysqli_stmt_close($stmt);

    $article = fetch_article($dbc, $id);
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

require 'header.php';
?>
<main class="main-content article-page">
    <?php if ($error !== ''): ?>
        <section class="form-section message-box message-error">
            <h1>Vijest nije spremljena</h1>
            <p><?= h($error) ?></p>
            <p><a class="button" href="unos.php">Povratak na unos</a></p>
        </section>
    <?php elseif ($article !== null): ?>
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
            <div class="article-body"><?= nl2br(h($article['tekst'])) ?></div>
            <p class="after-article"><a class="button" href="index.php">Natrag na naslovnicu</a></p>
        </article>
    <?php endif; ?>
</main>
<?php
mysqli_close($dbc);
require 'footer.php';
