<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle = 'Kategori Resep | Smart Recipe';
$activePage = 'categories';
$baseUrl = '../';
$categories = $conn->query(
    "SELECT k.id_kategori, k.nama_kategori, k.deskripsi, COUNT(r.id_resep) AS jumlah_resep
     FROM kategori k LEFT JOIN resep r ON r.id_kategori = k.id_kategori
     GROUP BY k.id_kategori, k.nama_kategori, k.deskripsi ORDER BY k.id_kategori ASC"
)->fetchAll();
include dirname(__DIR__) . '/includes/header.php';
?>
<main class="page-main container">
    <section class="category-page-banner">
        <span class="eyebrow">Jelajahi koleksi masakan</span>
        <h1>Kategori Resep</h1>
        <p>Pilih kategori yang kamu suka!</p>
        <span class="category-leaf category-leaf--left">❧</span>
        <span class="category-leaf category-leaf--right">❧</span>
    </section>
    <section class="category-page-grid">
        <?php foreach ($categories as $category): ?>
            <a class="category-feature-card" href="recipes.php?kategori=<?= (int) $category['id_kategori'] ?>">
                <span class="category-feature-icon"><?= e(categoryEmoji($category['nama_kategori'])) ?></span>
                <h2><?= e($category['nama_kategori']) ?></h2>
                <p><?= e($category['deskripsi'] ?: 'Jelajahi pilihan resep dalam kategori ini.') ?></p>
                <span class="category-count"><?= (int) $category['jumlah_resep'] ?> resep tersedia</span>
                <span class="category-arrow">→</span>
            </a>
        <?php endforeach; ?>
    </section>
</main>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
