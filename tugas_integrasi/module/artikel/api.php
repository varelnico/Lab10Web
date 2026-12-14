<?php
$pageTitle = 'Demo API Artikel';
$apiUrl = BASE_URL . '/api/artikel.php';
?>
<h2>Demo API Artikel</h2>
<p>Halaman ini mengambil daftar artikel dari endpoint JSON menggunakan JavaScript Fetch.</p>
<div id="api-app" data-api-url="<?= htmlspecialchars($apiUrl, ENT_QUOTES, 'UTF-8') ?>" data-logged-in="<?= Auth::check() ? '1' : '0' ?>">
    <div class="actions" style="margin: 12px 0;">
        <button type="button" id="reload-articles">Muat Ulang Data</button>
        <span id="api-state" role="status" aria-live="polite">Memuat data...</span>
    </div>
    <div id="api-error" class="notice error" hidden></div>
    <div id="article-list"></div>
    <?php if (Auth::check()): ?>
        <hr>
        <h3>Tambah Artikel tanpa Reload</h3>
        <form id="article-form">
            <p><label>Judul<br><input type="text" name="judul" maxlength="180" required></label></p>
            <p><label>Isi Artikel<br><textarea name="isi" rows="4" required></textarea></label></p>
            <p><label>Kategori ID<br><input type="number" name="kategori_id" min="1" placeholder="Kosongkan jika tanpa kategori"></label></p>
            <p><label>Status<br><select name="status"><option value="draft">Draft</option><option value="publikasi">Publikasi</option></select></label></p>
            <p><label>Tag<br><input type="text" name="tag" placeholder="Contoh: teknologi, web"></label></p>
            <button type="submit">Simpan Artikel</button>
            <span id="form-state" role="status" aria-live="polite"></span>
        </form>
    <?php else: ?>
        <p class="notice">Mode pengunjung: GET dapat digunakan tanpa login. Login diperlukan untuk menambahkan, mengubah, atau menghapus artikel.</p>
        <p><a class="button" href="<?= BASE_URL ?>/auth/login">Login untuk menambah artikel</a></p>
    <?php endif; ?>
</div>
<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>
