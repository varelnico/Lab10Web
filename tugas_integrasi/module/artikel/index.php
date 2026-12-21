<?php
$pageTitle = 'Daftar Artikel';
$listApiUrl = BASE_URL . '/api/artikel-list.php';
?>
<h2>Daftar Artikel</h2>
<p>Daftar artikel dengan pencarian langsung dan pagination tanpa reload halaman.</p>

<div id="article-browser" data-api-url="<?= htmlspecialchars($listApiUrl, ENT_QUOTES, 'UTF-8') ?>">
    <div class="article-toolbar">
        <label for="article-keyword">Cari artikel</label>
        <input
            type="search"
            id="article-keyword"
            placeholder="Cari berdasarkan judul atau isi artikel..."
            autocomplete="off"
            maxlength="100"
        >
        <label for="article-per-page">Data per halaman</label>
        <select id="article-per-page">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="20">20</option>
        </select>
    </div>

    <p id="article-status" class="list-status" role="status" aria-live="polite">Memuat data...</p>
    <div id="article-error" class="notice error" hidden></div>
    <div id="article-list" aria-live="polite"></div>
    <nav id="article-pagination" class="pagination" aria-label="Navigasi halaman"></nav>
</div>

<script src="<?= BASE_URL ?>/assets/js/artikel-list.js" defer></script>
