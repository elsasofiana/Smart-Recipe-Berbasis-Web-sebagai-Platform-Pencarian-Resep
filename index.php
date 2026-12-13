<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Smart Recipe | Masak Jadi Lebih Mudah';
$activePage = 'home';
$baseUrl = '';

$recipes = $conn->query(
    "SELECT r.*, k.nama_kategori
     FROM resep r
     INNER JOIN kategori k ON k.id_kategori = r.id_kategori
     ORDER BY r.created_at DESC, r.id_resep DESC
     LIMIT 4"
)->fetchAll();

$categories = $conn->query(
    "SELECT k.id_kategori, k.nama_kategori, k.deskripsi, COUNT(r.id_resep) AS jumlah_resep
     FROM kategori k
     LEFT JOIN resep r ON r.id_kategori = k.id_kategori
     GROUP BY k.id_kategori, k.nama_kategori, k.deskripsi
     ORDER BY k.id_kategori ASC"
)->fetchAll();

$ingredientOptions = $conn->query("SELECT nama_bahan FROM bahan ORDER BY nama_bahan ASC")->fetchAll(PDO::FETCH_COLUMN);
$heroRecipe = $recipes[0] ?? null;
$heroImage = $heroRecipe ? recipeImageUrl($heroRecipe['gambar'] ?? null, '') : null;
$heroIllustration = $heroRecipe ? recipeIllustrationUrl($heroRecipe['nama_resep'], '') : 'assets/images/illustrations/rice-bowl.svg';

include __DIR__ . '/includes/header.php';
?>
<main>
    <section class="home-hero">
        <div class="container home-hero__inner">
            <div class="home-hero__copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> Teman memasak sehari-hari</span>
                <h1>Masak Jadi<br><span>Lebih Mudah!</span></h1>
                <p>Temukan resep lezat berdasarkan bahan yang kamu punya di rumah.</p>
                <a class="button button--primary" href="pages/recipes.php">Mulai Cari Resep <span>→</span></a>
                <div class="hero-doodle hero-doodle--heart">♡</div>
            </div>
            <div class="home-hero__visual">
                <div class="hero-sun"></div>
                <div class="hero-spark hero-spark--one">✳</div>
                <div class="hero-spark hero-spark--two">✦</div>
                <div class="hero-food-frame">
                 <img class="hero-team-photo"
                  src="assets/images/chef-elsa-dian.jpeg"
                  alt="Ilustrasi Chef Dian dan Elsa">
            </div>
                <span class="leaf leaf--one">❧</span>
                <span class="leaf leaf--two">❧</span>
            </div>
        </div>
        <div class="home-search-wrap container">
            <form class="home-search-card ingredient-search" action="pages/recipes.php" method="GET">
                <h2><span>⌕</span> Cari Resep Berdasarkan Bahan</h2>
                <div class="home-search-row">
                    <label class="sr-only" for="home-ingredients">Masukkan bahan makanan</label>
                    <input id="home-ingredients" type="text" name="bahan" list="home-ingredient-list" placeholder="Contoh: telur, nasi, bawang merah..." autocomplete="off">
                    <datalist id="home-ingredient-list">
                        <?php foreach ($ingredientOptions as $ingredient): ?>
                            <option value="<?= e($ingredient) ?>">
                        <?php endforeach; ?>
                    </datalist>
                    <button class="button button--primary" type="submit">⌕ Cari Resep</button>
                </div>
            </form>
        </div>
    </section>

    <section class="section container home-popular">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Inspirasi untuk hari ini</span>
                <h2><span class="heading-flame">♨</span> Resep Populer Minggu Ini</h2>
            </div>
            <a class="text-link" href="pages/recipes.php">Lihat semua resep →</a>
        </div>
        <?php if ($recipes): ?>
            <div class="recipe-grid recipe-grid--home">
                <?php foreach ($recipes as $recipe): ?>
                    <?php include __DIR__ . '/includes/recipe-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><div class="empty-state__icon">🍲</div><h3>Belum ada resep</h3><p>Tambahkan resep ke database agar tampil di sini.</p></div>
        <?php endif; ?>
    </section>

    <section class="category-strip">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow">Pilih sesuai selera</span><h2>Kategori Resep</h2></div>
                <a class="text-link" href="pages/categories.php">Jelajahi kategori →</a>
            </div>
            <div class="category-grid category-grid--compact">
                <?php foreach ($categories as $category): ?>
                    <a class="category-card" href="pages/recipes.php?kategori=<?= (int) $category['id_kategori'] ?>">
                        <span class="category-card__icon"><?= e(categoryEmoji($category['nama_kategori'])) ?></span>
                        <strong><?= e($category['nama_kategori']) ?></strong>
                        <small><?= (int) $category['jumlah_resep'] ?> resep</small>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="nutrition-teaser container">
        <div class="nutrition-teaser__icon">🥗</div>
        <div>
            <span class="eyebrow">Belajar mengenal makanan</span>
            <h2>Sudah tahu arti kalori, protein, lemak, dan karbohidrat?</h2>
            <p>Kenali informasi nutrisi yang ditampilkan pada setiap resep agar kamu lebih memahami makanan yang disajikan.</p>
        </div>
        <a class="button button--outline" href="pages/about.php#nutrisi">Pelajari Nutrisi →</a>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
