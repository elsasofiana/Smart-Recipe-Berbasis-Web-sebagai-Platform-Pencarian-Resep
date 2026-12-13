<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle = 'Tentang Smart Recipe';
$activePage = 'about';
$baseUrl = '../';
include dirname(__DIR__) . '/includes/header.php';
?>
<main class="page-main container about-page">
    <section class="about-hero-card">
        <div class="about-illustration">
            <img 
                 src="../assets/images/foto-kami.jpeg" 
                 alt="Foto tim Smart Recipe"
                 style="width: 250px; height: 250px; object-fit: cover; border-radius: 50%; border: 12px solid white; display: block;"
            >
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

<div class="calorie-guide">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Kenali kebutuhan tubuhmu</span>
            <h2>Kebutuhan Kalori Harian</h2>
            <p class="section-subtitle">
                Kebutuhan kalori setiap orang berbeda-beda,
                bergantung pada usia, jenis kelamin, ukuran tubuh,
                dan tingkat aktivitas fisik.
            </p>
        </div>
    </div>

    <div class="calorie-table-wrapper">
        <table class="calorie-table">
            <thead>
                <tr>
                    <th>Kelompok</th>
                    <th>Perkiraan Kebutuhan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Perempuan dewasa, aktivitas ringan</td>
                    <td>1.600–2.000 kkal</td>
                </tr>
                <tr>
                    <td>Perempuan dewasa, aktivitas sedang</td>
                    <td>1.800–2.200 kkal</td>
                </tr>
                <tr>
                    <td>Laki-laki dewasa, aktivitas ringan</td>
                    <td>2.000–2.400 kkal</td>
                </tr>
                <tr>
                    <td>Laki-laki dewasa, aktivitas sedang</td>
                    <td>2.200–2.800 kkal</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="nutrition-disclaimer">
        Catatan: Angka tersebut merupakan perkiraan umum untuk orang
        dewasa dan bukan batas kebutuhan yang berlaku untuk semua orang.
    </p>

    <div class="calorie-distribution">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Contoh pola makan</span>
                <h2>Pembagian Kalori dalam Sehari</h2>
                <p class="section-subtitle">
                    Berikut contoh pembagian kalori apabila kebutuhan
                    energi harian seseorang adalah 2.000 kkal.
                </p>
            </div>
        </div>

        <div class="calorie-total">
            <strong>2.000</strong>
            <span>kkal per hari</span>
        </div>

        <div class="calorie-table-wrapper">
            <table class="calorie-table">
                <thead>
                    <tr>
                        <th>Waktu Makan</th>
                        <th>Persentase</th>
                        <th>Jumlah Kalori</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>🌅 Sarapan</td>
                        <td>20%</td>
                        <td>400 kkal</td>
                    </tr>
                    <tr>
                        <td>🍛 Makan siang</td>
                        <td>35%</td>
                        <td>700 kkal</td>
                    </tr>
                    <tr>
                        <td>🍽️ Makan malam</td>
                        <td>30%</td>
                        <td>600 kkal</td>
                    </tr>
                    <tr>
                        <td>🍎 Camilan</td>
                        <td>15%</td>
                        <td>300 kkal</td>
                    </tr>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td><strong>100%</strong></td>
                        <td><strong>2.000 kkal</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="nutrition-disclaimer">
            Pembagian ini hanya contoh. Kebutuhan dan pembagian energi
            dapat disesuaikan dengan kondisi serta pola makan masing-masing.
        </p>
    </div>
</div>
    </section>
</main>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
