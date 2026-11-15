<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle = 'Tentang Smart Recipe';
$activePage = 'about';
$baseUrl = '../';
include dirname(__DIR__) . '/includes/header.php';
?>
<main class="page-main container about-page">
    <section class="about-hero-card">
        <div class="about-illustration" aria-hidden="true">
            <div class="about-plate">🥗</div>
            <span class="about-heart about-heart--one">♥</span>
            <span class="about-heart about-heart--two">♥</span>
            <span class="about-spark">✦</span>
        </div>
        <div class="about-copy">
            <span class="eyebrow">Cerita di balik Smart Recipe</span>
            <h1>Tentang Kami</h1>
            <p>Smart Recipe hadir untuk membantu kamu menemukan ide masakan lezat berdasarkan bahan yang tersedia di rumah. Masak lebih mudah, kurangi kebingungan saat memilih menu, dan kenali informasi nutrisi dari makananmu.</p>
            <a class="button button--primary" href="recipes.php">Mulai Cari Resep →</a>
        </div>
    </section>

    <section class="about-values">
        <div><span>🥕</span><h2>Praktis</h2><p>Temukan inspirasi menu dari bahan yang sudah kamu miliki.</p></div>
        <div><span>🍲</span><h2>Mudah dipahami</h2><p>Lihat bahan, takaran, waktu, dan langkah memasak dalam satu tempat.</p></div>
        <div><span>🌿</span><h2>Lebih mengenal nutrisi</h2><p>Pelajari informasi kalori dan zat gizi yang ditampilkan pada resep.</p></div>
    </section>

    <section class="nutrition-education" id="nutrisi">
        <div class="section-heading">
            <div><span class="eyebrow">Yuk, kenali makananmu</span><h2>Apa arti informasi nutrisi?</h2><p class="section-subtitle">Berikut penjelasan singkat istilah nutrisi yang ditampilkan pada detail resep.</p></div>
        </div>
        <div class="nutrition-info-grid">
            <article class="nutrition-info-card"><div class="nutrition-info-card__icon">🔥</div><h3>Kalori</h3><p>Kalori adalah satuan untuk menyatakan energi yang diperoleh tubuh dari makanan. Pada resep, jumlahnya ditampilkan dalam kilokalori (kkal).</p></article>
            <article class="nutrition-info-card"><div class="nutrition-info-card__icon">🌾</div><h3>Karbohidrat</h3><p>Karbohidrat merupakan salah satu sumber energi bagi tubuh. Contoh bahan makanan yang mengandung karbohidrat adalah nasi, kentang, roti, dan jagung.</p></article>
            <article class="nutrition-info-card"><div class="nutrition-info-card__icon">💪</div><h3>Protein</h3><p>Protein membantu membangun dan memperbaiki jaringan tubuh. Protein dapat ditemukan pada telur, ikan, ayam, tahu, tempe, dan kacang-kacangan.</p></article>
            <article class="nutrition-info-card"><div class="nutrition-info-card__icon">🥑</div><h3>Lemak</h3><p>Lemak merupakan sumber energi dan membantu tubuh menjalankan beberapa fungsi penting. Lemak terdapat pada minyak, kacang-kacangan, ikan, dan alpukat.</p></article>
        </div>
        <p class="nutrition-disclaimer">Catatan: Nilai nutrisi pada Smart Recipe merupakan perkiraan berdasarkan data dalam database. Nilai sebenarnya dapat berbeda bergantung pada jenis bahan, takaran, cara memasak, dan jumlah porsi.</p>
    </section>
</main>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
