<?php
$pageTitle = $pageTitle ?? 'Newsweek projekt';
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Newsweek stil - projekt iz Programiranja web aplikacija">
    <title><?= h($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <div class="brand-bar">
            <p class="edition-date">Sat, May 18, 2019</p>
            <a class="brand" href="index.php" aria-label="Početna stranica">Newsweek<span>.</span></a>
        </div>
        <nav class="main-nav" aria-label="Glavna navigacija">
            <a class="<?= $activeNav === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
            <a class="<?= $activeNav === 'us' ? 'active' : '' ?>" href="kategorija.php?category=us">U.S.</a>
            <a class="<?= $activeNav === 'world' ? 'active' : '' ?>" href="kategorija.php?category=world">World</a>
            <a class="<?= $activeNav === 'culture' ? 'active' : '' ?>" href="kategorija.php?category=culture">Kultura</a>
            <a class="<?= $activeNav === 'submit' ? 'active' : '' ?>" href="unos.php">Unos vijesti</a>
            <a class="<?= $activeNav === 'admin' ? 'active' : '' ?>" href="administrator.php">Administracija</a>
        </nav>
    </header>
