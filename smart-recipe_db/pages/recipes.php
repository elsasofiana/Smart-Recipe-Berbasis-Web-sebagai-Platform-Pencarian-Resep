<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$pageTitle = 'Cari Resep | Smart Recipe';
$activePage = 'recipes';
$baseUrl = '../';
$searchText = trim((string) ($_GET['bahan'] ?? ''));
$categoryId = filter_input(INPUT_GET, 'kategori', FILTER_VALIDATE_INT);
$categoryId = ($categoryId !== false && $categoryId !== null && $categoryId > 0) ? $categoryId : null;
$searchTerms = splitIngredientSearch($searchText);

$categories = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY id_kategori ASC")->fetchAll();
$ingredientOptions = $conn->query("SELECT nama_bahan FROM bahan ORDER BY nama_bahan ASC")->fetchAll(PDO::FETCH_COLUMN);

$sql = "SELECT r.*, k.nama_kategori
        FROM resep r
        INNER JOIN kategori k ON k.id_kategori = r.id_kategori";
$params = [];
if ($categoryId !== null) {
    $sql .= " WHERE r.id_kategori = ?";
    $params[] = $categoryId;
}
$sql .= " ORDER BY r.nama_resep ASC";
$statement = $conn->prepare($sql);
$statement->execute($params);
$recipes = $statement->fetchAll();

$ingredientMap = getIngredientsByRecipe($conn, array_column($recipes, 'id_resep'));
$filteredRecipes = [];
foreach ($recipes as $recipe) {
    $recipeId = (int) $recipe['id_resep'];
    $recipe['ingredients'] = $ingredientMap[$recipeId] ?? [];
    if ($searchTerms) {
        $matchInfo = calculateRecipeMatch($recipe['ingredients'], $searchTerms);
        if ($matchInfo['matched_count'] === 0) continue;
        $recipe['match_info'] = $matchInfo;
    }
    $filteredRecipes[] = $recipe;
}
if ($searchTerms) {
    usort($filteredRecipes, static function ($a, $b) {
        $aMatch = $a['match_info'];
        $bMatch = $b['match_info'];
        return ($bMatch['match_percent'] <=> $aMatch['match_percent'])
            ?: ($bMatch['matched_count'] <=> $aMatch['matched_count'])
            ?: strcmp($a['nama_resep'], $b['nama_resep']);
    });
}

include dirname(__DIR__) . '/includes/header.php';
?>
<main class="page-main container">
    <section class="search-page-banner">
        <div>
            <span class="eyebrow">Temukan menu dari isi dapurmu</span>
            <h1><span class="banner-search-icon">⌕</span> Cari Resep</h1>
            <p>Masukkan bahan yang tersedia, dan dapatkan rekomendasi menu terbaik!</p>
        </div>
        <div class="banner-ingredients" aria-hidden="true">🥕 🧅 🥬</div>
    </section>

    <section class="ingredient-picker" aria-label="Pilih bahan yang tersedia">
        <form class="chip-search-form" action="recipes.php" method="GET" data-chip-form>
            <?php if ($categoryId !== null): ?>
                <input type="hidden" name="kategori" value="<?= (int) $categoryId ?>">
            <?php endif; ?>
            <label class="picker-title" for="ingredient-chip-input">🧺 Bahan yang tersedia:</label>
            <div class="chip-search-row">
                <div class="chip-input-area">
                    <div class="ingredient-chips" data-chip-list>
                        <?php foreach ($searchTerms as $term): ?>
                            <span class="ingredient-chip"><span><?= e($term) ?></span><button type="button" aria-label="Hapus <?= e($term) ?>" data-remove-chip>×</button></span>
                        <?php endforeach; ?>
                        <input id="ingredient-chip-input" type="text" data-chip-input list="ingredient-options" placeholder="Ketik bahan, lalu tekan Enter..." autocomplete="off">
                    </div>
                </div>
                <datalist id="ingredient-options">
                    <?php foreach ($ingredientOptions as $ingredient): ?>
                        <option value="<?= e($ingredient) ?>">
                    <?php endforeach; ?>
                </datalist>
                <button class="button button--primary search-submit" type="submit">Cari & Rekomendasikan <span>→</span></button>
            </div>
            <input type="hidden" name="bahan" value="<?= e(implode(', ', $searchTerms)) ?>" data-chip-hidden>
            <p class="picker-help">Ketik nama bahan kemudian tekan Enter. Kamu bisa memasukkan lebih dari satu bahan.</p>
        </form>
    </section>

    <?php if ($searchTerms): ?>
        <div class="result-alert"><span>✓</span><p>Ditemukan <strong><?= count($filteredRecipes) ?> resep</strong> yang cocok dengan bahan kamu!</p></div>
    <?php endif; ?>

    <div class="results-heading">
        <div>
            <span class="eyebrow"><?= $searchTerms ? 'Hasil pencarian' : 'Koleksi Smart Recipe' ?></span>
            <h2><?= $searchTerms ? 'Rekomendasi untukmu' : 'Semua Resep' ?></h2>
            <p><?= count($filteredRecipes) ?> resep tersedia<?= $searchTerms ? ' berdasarkan bahan yang kamu pilih.' : ' untuk kamu jelajahi.' ?></p>
        </div>
        <?php if ($searchText !== '' || $categoryId !== null): ?>
            <a class="clear-filter" href="recipes.php">Hapus filter ×</a>
        <?php endif; ?>
    </div>

    <div class="filter-row">
        <a class="filter-chip <?= $categoryId === null ? 'is-selected' : '' ?>" href="recipes.php<?= $searchTerms ? '?bahan=' . rawurlencode(implode(', ', $searchTerms)) : '' ?>">Semua kategori</a>
        <?php foreach ($categories as $category): ?>
            <?php $queryParts = ['kategori' => (int) $category['id_kategori']]; if ($searchTerms) $queryParts['bahan'] = implode(', ', $searchTerms); ?>
            <a class="filter-chip <?= $categoryId === (int) $category['id_kategori'] ? 'is-selected' : '' ?>" href="recipes.php?<?= e(http_build_query($queryParts)) ?>"><?= e($category['nama_kategori']) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($filteredRecipes): ?>
        <div class="recipe-grid recipe-grid--catalog">
            <?php foreach ($filteredRecipes as $recipe): ?>
                <?php include dirname(__DIR__) . '/includes/recipe-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state empty-state--large">
            <div class="empty-state__icon">🔎</div>
            <h3>Resep belum ditemukan</h3>
            <p>Coba masukkan bahan lain yang tersedia di database, misalnya telur, nasi, bawang merah, atau kangkung.</p>
            <a class="button button--primary" href="recipes.php">Tampilkan semua resep</a>
        </div>
    <?php endif; ?>
</main>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
