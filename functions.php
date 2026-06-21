<?php

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function categories(): array
{
    return [
        'us' => 'U.S.',
        'world' => 'World',
        'culture' => 'Kultura',
    ];
}

function category_label(string $category): string
{
    $allCategories = categories();
    return $allCategories[$category] ?? 'Ostalo';
}

function category_is_valid(string $category): bool
{
    return array_key_exists($category, categories());
}

function article_image_url(string $filename): string
{
    return 'img/' . rawurlencode($filename);
}

function fetch_articles_by_category(mysqli $dbc, string $category, ?int $limit = null): array
{
    $sql = 'SELECT id, datum, autor, naslov, sazetak, tekst, slika, kategorija, arhiva
            FROM vijesti
            WHERE arhiva = 0 AND kategorija = ?
            ORDER BY datum DESC, id DESC';

    if ($limit !== null) {
        $sql .= ' LIMIT ?';
    }

    $stmt = mysqli_prepare($dbc, $sql);

    if ($limit !== null) {
        mysqli_stmt_bind_param($stmt, 'si', $category, $limit);
    } else {
        mysqli_stmt_bind_param($stmt, 's', $category);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $articles = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $articles;
}

function fetch_article(mysqli $dbc, int $id): ?array
{
    $stmt = mysqli_prepare(
        $dbc,
        'SELECT id, datum, autor, naslov, sazetak, tekst, slika, kategorija, arhiva
         FROM vijesti
         WHERE id = ?'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $article = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    return $article;
}

function fetch_all_articles(mysqli $dbc): array
{
    $result = mysqli_query(
        $dbc,
        'SELECT id, datum, autor, naslov, sazetak, tekst, slika, kategorija, arhiva
         FROM vijesti
         ORDER BY datum DESC, id DESC'
    );

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function upload_image(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Slanje slike nije uspjelo. Pokušaj ponovno.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Slika može biti velika najviše 5 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Dopuštene su JPG, PNG, GIF i WEBP slike.');
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    $directory = __DIR__ . '/img';

    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        throw new RuntimeException('Direktorij za slike nije moguće izraditi.');
    }

    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('Slika nije spremljena na server.');
    }

    return $filename;
}

function render_category_options(string $selected = ''): void
{
    foreach (categories() as $slug => $label) {
        $isSelected = $slug === $selected ? ' selected' : '';
        echo '<option value="' . h($slug) . '"' . $isSelected . '>' . h($label) . '</option>';
    }
}

function format_date(string $date): string
{
    $timestamp = strtotime($date);
    return $timestamp ? date('d.m.Y.', $timestamp) : $date;
}
