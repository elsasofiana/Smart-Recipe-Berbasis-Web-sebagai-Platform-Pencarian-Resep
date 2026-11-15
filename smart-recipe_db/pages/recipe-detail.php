<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$recipeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$recipeId || $recipeId < 1) {
    header('Location: recipes.php');
    exit;
}
$statement = $conn->prepare(
    "SELECT r.*, k.nama_kategori FROM resep r
     INNER JOIN kategori k ON k.id_kategori = r.id_kategori
     WHERE r.id_resep = ? LIMIT 1"
);
$statement->execute([$recipeId]);
$recipe = $statement->fetch();
if (!$recipe) {
    http_response_code(404);
    $pageTitle = 'Resep Tidak Ditemukan';
    $activePage = 'recipes';
    $baseUrl = '../';
    include dirname(__DIR__) . '/includes/header.php';
    echo '<main class="container page-main"><div class="empty-state"><div class="empty-state__icon">🍽️</div><h1>Resep tidak ditemukan</h1><p>Resep yang kamu cari belum tersedia.</p><a class="button button--primary" href="recipes.php">Kembali ke resep</a></div></main>';
    include dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$pageTitle = $recipe['nama_resep'] . ' | Smart Recipe';
$activePage = 'recipes';
$baseUrl = '../';
$ingredientMap = getIngredientsByRecipe($conn, [$recipeId]);
$ingredients = $ingredientMap[$recipeId] ?? [];
$stepStatement = $conn->prepare("SELECT nomor_urutan, instruksi FROM langkah_memasak WHERE id_resep = ? ORDER BY nomor_urutan ASC");
$stepStatement->execute([$recipeId]);
$steps = $stepStatement->fetchAll();
$imageUrl = recipeImageUrl($recipe['gambar'] ?? null, $baseUrl);
$illustrationUrl = recipeIllustrationUrl($recipe['nama_resep'], $baseUrl);
include dirname(__DIR__) . '/includes/header.php';
?>
<main class="page-main container detail-page">
    <a class="back-link" href="recipes.php">← Kembali ke daftar resep</a>
    <section class="detail-hero">
        <div class="detail-visual"><img src="<?= e($imageUrl ?: $illustrationUrl) ?>" alt="<?= e($recipe['nama_resep']) ?>"></div>
        <div class="detail-intro">
            <span class="recipe-category-label"><?= e($recipe['nama_kategori']) ?></span>
            <h1><?= e($recipe['nama_resep']) ?></h1>
            <p><?= e($recipe['deskripsi'] ?? 'Resep sederhana untuk dicoba di rumah.') ?></p>
            <div class="detail-meta"><span>◷ <?= (int) $recipe['waktu_menit'] ?> menit</span><span>🍽 Porsi sesuai resep</span></div>
            <div class="detail-highlights">
                <div><b><?= formatNutrition($recipe['kalori']) ?></b><small>kkal</small></div>
                <div><b><?= formatNutrition($recipe['protein']) ?>g</b><small>Protein</small></div>
                <div><b><?= formatNutrition($recipe['lemak']) ?>g</b><small>Lemak</small></div>
                <div><b><?= formatNutrition($recipe['karbohidrat']) ?>g</b><small>Karbo</small></div>
            </div>
        </div>
    </section>

    <section class="detail-columns">
        <article class="detail-panel">
            <div class="panel-heading"><span class="eyebrow">Siapkan dahulu</span><h2>🧺 Bahan-Bahan</h2></div>
            <?php if ($ingredients): ?>
                <ul class="ingredient-list">
                    <?php foreach ($ingredients as $ingredient): ?>
                        <li><span><?= e($ingredient['nama_bahan']) ?></span><strong><?= e($ingredient['takaran']) ?></strong></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?><p class="muted-text">Belum ada bahan yang tercatat untuk resep ini.</p><?php endif; ?>
        </article>
        <article class="detail-panel">
            <div class="panel-heading"><span class="eyebrow">Ikuti tahapannya</span><h2>👩‍🍳 Langkah-Langkah</h2></div>
            <?php if ($steps): ?>
                <ol class="steps-list">
                    <?php foreach ($steps as $step): ?>
                        <li><span class="step-number"><?= (int) $step['nomor_urutan'] ?></span><p><?= e($step['instruksi']) ?></p></li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?><p class="muted-text">Langkah memasak belum tersedia untuk resep ini.</p><?php endif; ?>
        </article>
    </section>

    <section class="nutrition-detail-box">
        <div><span class="eyebrow">Perkiraan per porsi</span><h2>Informasi Nutrisi</h2><p>Kenali kandungan nutrisi dalam resep ini.</p></div>
        <div class="nutrition-grid">
            <div class="nutrition-card"><span>🔥</span><strong><?= formatNutrition($recipe['kalori']) ?></strong><small>Kalori (kkal)</small></div>
            <div class="nutrition-card"><span>💪</span><strong><?= formatNutrition($recipe['protein']) ?> g</strong><small>Protein</small></div>
            <div class="nutrition-card"><span>🥑</span><strong><?= formatNutrition($recipe['lemak']) ?> g</strong><small>Lemak</small></div>
            <div class="nutrition-card"><span>🌾</span><strong><?= formatNutrition($recipe['karbohidrat']) ?> g</strong><small>Karbohidrat</small></div>
        </div>
        <a class="nutrition-learn-link" href="about.php#nutrisi">Pelajari arti informasi nutrisi →</a>
        <p class="nutrition-disclaimer">Nilai nutrisi merupakan perkiraan berdasarkan data yang tersimpan di database.</p>
    </section>
</main>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
