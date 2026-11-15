<?php
$recipeName = (string) ($recipe['nama_resep'] ?? 'Resep');
$imageUrl = recipeImageUrl($recipe['gambar'] ?? null, $baseUrl ?? '');
$illustrationUrl = recipeIllustrationUrl($recipeName, $baseUrl ?? '');
$detailUrl = ($baseUrl ?? '') . 'pages/recipe-detail.php?id=' . (int) $recipe['id_resep'];
?>
<article class="recipe-card">
    <a class="recipe-card__visual" href="<?= e($detailUrl) ?>" aria-label="Lihat <?= e($recipeName) ?>">
        <img src="<?= e($imageUrl ?: $illustrationUrl) ?>" alt="Ilustrasi <?= e($recipeName) ?>" loading="lazy">
        <?php if (!empty($recipe['match_info'])): ?>
            <span class="match-badge"><?= (int) $recipe['match_info']['match_percent'] ?>% cocok</span>
        <?php endif; ?>
    </a>
    <div class="recipe-card__body">
        <div class="recipe-card__topline">
            <span class="recipe-category-label"><?= e($recipe['nama_kategori'] ?? 'Resep') ?></span>
            <span class="recipe-time">◷ <?= (int) ($recipe['waktu_menit'] ?? 0) ?> menit</span>
        </div>
        <h3><a href="<?= e($detailUrl) ?>"><?= e($recipeName) ?></a></h3>
        <div class="nutrition-mini" aria-label="Informasi nutrisi per porsi">
            <div><b>🔥 <?= formatNutrition($recipe['kalori'] ?? 0) ?></b><small>Kalori</small></div>
            <div><b><?= formatNutrition($recipe['protein'] ?? 0) ?>g</b><small>Protein</small></div>
            <div><b><?= formatNutrition($recipe['lemak'] ?? 0) ?>g</b><small>Lemak</small></div>
            <div><b><?= formatNutrition($recipe['karbohidrat'] ?? 0) ?>g</b><small>Karbo</small></div>
        </div>
        <?php if (!empty($recipe['match_info'])): ?>
            <div class="match-details">
                <p><strong>Bahan cocok:</strong> <?= e(implode(', ', array_column($recipe['match_info']['matched'], 'nama_bahan')) ?: '-') ?></p>
                <p><strong>Bahan kurang:</strong> <?= e(implode(', ', array_column($recipe['match_info']['missing'], 'nama_bahan')) ?: 'Tidak ada') ?></p>
            </div>
        <?php else: ?>
            <p class="recipe-card__description"><?= e($recipe['deskripsi'] ?? 'Resep sederhana untuk dicoba di rumah.') ?></p>
        <?php endif; ?>
        <a class="card-button" href="<?= e($detailUrl) ?>">Lihat Detail <span aria-hidden="true">→</span></a>
    </div>
</article>
