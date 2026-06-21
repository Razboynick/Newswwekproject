<?php
require_once 'functions.php';

$pageTitle = 'Unos vijesti - Newsweek';
$activeNav = 'submit';
require 'header.php';
?>
<main class="main-content">
    <section class="form-section" aria-labelledby="form-title">
        <p class="article-category">Administracija sadržaja</p>
        <h1 id="form-title">Unos nove vijesti</h1>
        <p class="form-intro">Nakon slanja, vijest se sprema u bazu i prikazuje u detaljnom obliku.</p>

        <form class="news-form" name="unos_vijesti" action="skripta.php" method="POST" enctype="multipart/form-data">
            <div class="form-item">
                <label for="title">Naslov vijesti</label>
                <input type="text" id="title" name="title" maxlength="255" required autofocus>
            </div>

            <div class="form-item">
                <label for="author">Autor</label>
                <input type="text" id="author" name="author" maxlength="100" value="Redakcija" required>
            </div>

            <div class="form-item">
                <label for="about">Kratki sadržaj vijesti</label>
                <textarea id="about" name="about" rows="4" maxlength="500" required></textarea>
            </div>

            <div class="form-item">
                <label for="content">Sadržaj vijesti</label>
                <textarea id="content" name="content" rows="12" required></textarea>
            </div>

            <div class="form-item">
                <label for="category">Kategorija vijesti</label>
                <select id="category" name="category" required>
                    <?php render_category_options('world'); ?>
                </select>
            </div>

            <div class="form-item">
                <label for="pphoto">Slika</label>
                <input type="file" id="pphoto" name="pphoto" accept="image/jpeg,image/png,image/gif,image/webp" required>
                <small>JPG, PNG, GIF ili WEBP, najviše 5 MB.</small>
            </div>

            <div class="form-check">
                <input type="checkbox" id="archive" name="archive" value="1">
                <label for="archive">Spremi vijest u arhivu (ne prikazuje se na naslovnici)</label>
            </div>

            <div class="form-actions">
                <button type="reset" class="button button-secondary">Poništi</button>
                <button type="submit" class="button">Prihvati</button>
            </div>
        </form>
    </section>
</main>
<?php require 'footer.php'; ?>
