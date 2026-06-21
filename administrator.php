<?php
session_start();
require_once 'connect.php';
require_once 'functions.php';

$pageTitle = 'Administracija - Newsweek';
$activeNav = 'admin';
$notice = '';
$error = '';

if (isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: administrator.php');
    exit;
}

if (isset($_POST['prijava'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['lozinka'] ?? '';

    $stmt = mysqli_prepare(
        $dbc,
        'SELECT id, ime, korisnicko_ime, lozinka, razina
         FROM korisnik
         WHERE korisnicko_ime = ?
         LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    if ($user !== null && password_verify($password, $user['lozinka'])) {
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['korisnicko_ime'] = $user['korisnicko_ime'];
        $_SESSION['ime'] = $user['ime'];
        $_SESSION['razina'] = (int) $user['razina'];
        header('Location: administrator.php');
        exit;
    }

    $error = 'Pogrešno korisničko ime ili lozinka. Ako nemaš račun, registriraj se.';
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = $isLoggedIn && (int) ($_SESSION['razina'] ?? 0) === 1;

if ($isAdmin && isset($_POST['delete'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = mysqli_prepare($dbc, 'DELETE FROM vijesti WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $notice = 'Vijest je obrisana.';
    }
}

if ($isAdmin && isset($_POST['update'])) {
    try {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $title = trim($_POST['title'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $about = trim($_POST['about'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $category = $_POST['category'] ?? '';
        $archive = isset($_POST['archive']) ? 1 : 0;

        if (!$id || $title === '' || $author === '' || $about === '' || $content === '') {
            throw new RuntimeException('Sva obavezna polja moraju biti ispunjena.');
        }
        if (!is_string($category) || !category_is_valid($category)) {
            throw new RuntimeException('Kategorija nije ispravna.');
        }

        $newImage = upload_image($_FILES['pphoto'] ?? []);

        if ($newImage !== null) {
            $stmt = mysqli_prepare(
                $dbc,
                'UPDATE vijesti
                 SET naslov = ?, autor = ?, sazetak = ?, tekst = ?, slika = ?, kategorija = ?, arhiva = ?
                 WHERE id = ?'
            );
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssii',
                $title,
                $author,
                $about,
                $content,
                $newImage,
                $category,
                $archive,
                $id
            );
        } else {
            $stmt = mysqli_prepare(
                $dbc,
                'UPDATE vijesti
                 SET naslov = ?, autor = ?, sazetak = ?, tekst = ?, kategorija = ?, arhiva = ?
                 WHERE id = ?'
            );
            mysqli_stmt_bind_param($stmt, 'sssssii', $title, $author, $about, $content, $category, $archive, $id);
        }

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $notice = 'Vijest je izmijenjena.';
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

require 'header.php';
?>
<main class="main-content">
    <section class="admin-section" aria-labelledby="admin-title">
        <p class="article-category">Upravljanje sadržajem</p>
        <h1 id="admin-title">Administracija</h1>

        <?php if ($notice !== ''): ?>
            <div class="message-box message-success"><?= h($notice) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="message-box message-error"><?= h($error) ?></div>
        <?php endif; ?>

        <?php if (!$isLoggedIn): ?>
            <div class="login-panel">
                <h2>Prijava</h2>
                <form class="news-form compact-login" action="administrator.php" method="POST">
                    <div class="form-item">
                        <label for="login-username">Korisničko ime</label>
                        <input type="text" id="login-username" name="username" required>
                    </div>
                    <div class="form-item">
                        <label for="login-password">Lozinka</label>
                        <input type="password" id="login-password" name="lozinka" required>
                    </div>
                    <div class="form-actions">
                        <button class="button" type="submit" name="prijava" value="1">Prijavi se</button>
                    </div>
                </form>
                <p>Nemaš račun? <a href="registracija.php">Registriraj se</a>.</p>
            </div>
        <?php elseif (!$isAdmin): ?>
            <div class="message-box message-warning">
                Bok <?= h($_SESSION['ime'] ?? $_SESSION['korisnicko_ime']) ?>! Uspješno si prijavljen, ali nemaš administratorska prava.
            </div>
            <form action="administrator.php" method="POST"><button class="button button-secondary" type="submit" name="logout" value="1">Odjava</button></form>
        <?php else: ?>
            <div class="admin-topline">
                <p>Prijavljen: <strong><?= h($_SESSION['korisnicko_ime']) ?></strong></p>
                <form action="administrator.php" method="POST"><button class="button button-secondary" type="submit" name="logout" value="1">Odjava</button></form>
            </div>

            <?php foreach (fetch_all_articles($dbc) as $article): ?>
                <form class="admin-card" action="administrator.php" method="POST" enctype="multipart/form-data">
                    <div class="admin-thumb">
                        <img src="<?= h(article_image_url($article['slika'])) ?>" alt="<?= h($article['naslov']) ?>">
                    </div>
                    <div class="admin-fields">
                        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                        <div class="form-item">
                            <label for="title-<?= (int) $article['id'] ?>">Naslov vijesti</label>
                            <input id="title-<?= (int) $article['id'] ?>" type="text" name="title" value="<?= h($article['naslov']) ?>" required>
                        </div>
                        <div class="form-item">
                            <label for="author-<?= (int) $article['id'] ?>">Autor</label>
                            <input id="author-<?= (int) $article['id'] ?>" type="text" name="author" value="<?= h($article['autor']) ?>" required>
                        </div>
                        <div class="form-item">
                            <label for="about-<?= (int) $article['id'] ?>">Kratki sadržaj</label>
                            <textarea id="about-<?= (int) $article['id'] ?>" name="about" rows="3" required><?= h($article['sazetak']) ?></textarea>
                        </div>
                        <div class="form-item">
                            <label for="content-<?= (int) $article['id'] ?>">Sadržaj</label>
                            <textarea id="content-<?= (int) $article['id'] ?>" name="content" rows="7" required><?= h($article['tekst']) ?></textarea>
                        </div>
                        <div class="admin-row">
                            <div class="form-item">
                                <label for="category-<?= (int) $article['id'] ?>">Kategorija</label>
                                <select id="category-<?= (int) $article['id'] ?>" name="category"><?php render_category_options($article['kategorija']); ?></select>
                            </div>
                            <div class="form-item">
                                <label for="image-<?= (int) $article['id'] ?>">Nova slika (opcionalno)</label>
                                <input id="image-<?= (int) $article['id'] ?>" type="file" name="pphoto" accept="image/jpeg,image/png,image/gif,image/webp">
                            </div>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" id="archive-<?= (int) $article['id'] ?>" name="archive" value="1" <?= (int) $article['arhiva'] === 1 ? 'checked' : '' ?>>
                            <label for="archive-<?= (int) $article['id'] ?>">Arhiviraj vijest</label>
                        </div>
                        <div class="form-actions">
                            <button class="button" type="submit" name="update" value="1">Izmijeni</button>
                            <button class="button button-danger" type="submit" name="delete" value="1" data-confirm-delete>Izbriši</button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
<?php
mysqli_close($dbc);
require 'footer.php';
