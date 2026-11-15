<?php
$baseUrl = $baseUrl ?? '';
$pageTitle = $pageTitle ?? 'Smart Recipe';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Temukan rekomendasi resep dari bahan makanan yang tersedia di rumah.">
    <meta name="theme-color" content="#fff8ef">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($baseUrl) ?>assets/css/style.css">
    <script src="<?= e($baseUrl) ?>assets/js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="nav-wrap container">
        <a class="brand" href="<?= e($baseUrl) ?>index.php" aria-label="Smart Recipe beranda">
            <span class="brand__icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" role="img"><path d="M13 27c-4 0-7-3-7-7s3-7 7-7c1-6 6-9 11-9s10 3 11 9c5 0 8 3 8 8s-3 8-8 8h-2v9H15v-9h-2Z"/><path d="M16 24v14m16-14v14M21 38v5h7v-5"/></svg>
            </span>
            <span class="brand__name">Smart <b>Recipe</b></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false">☰</button>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a class="<?= $activePage === 'home' ? 'is-active' : '' ?>" href="<?= e($baseUrl) ?>index.php">Beranda</a>
            <a class="<?= $activePage === 'recipes' ? 'is-active' : '' ?>" href="<?= e($baseUrl) ?>pages/recipes.php">Cari Resep</a>
            <a class="<?= $activePage === 'categories' ? 'is-active' : '' ?>" href="<?= e($baseUrl) ?>pages/categories.php">Kategori</a>
            <a class="<?= $activePage === 'about' ? 'is-active' : '' ?>" href="<?= e($baseUrl) ?>pages/about.php">Tentang</a>
        </nav>
        <span class="header-avatar" aria-label="Smart Recipe">SR</span>
    </div>
</header>
