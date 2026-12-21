'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const browser = document.getElementById('article-browser');
    if (!browser) return;

    const apiUrl = browser.dataset.apiUrl;
    const keywordInput = document.getElementById('article-keyword');
    const perPageInput = document.getElementById('article-per-page');
    const status = document.getElementById('article-status');
    const errorBox = document.getElementById('article-error');
    const list = document.getElementById('article-list');
    const pagination = document.getElementById('article-pagination');

    let currentPage = 1;
    let debounceTimer = null;
    let activeController = null;

    function clearError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function renderArticles(items) {
        list.replaceChildren();

        if (!items.length) {
            const empty = document.createElement('p');
            empty.className = 'empty-state';
            empty.textContent = 'Data artikel tidak ditemukan.';
            list.appendChild(empty);
            return;
        }

        const table = document.createElement('table');
        table.className = 'table';
        const thead = document.createElement('thead');
        const headerRow = document.createElement('tr');

        ['Judul', 'Isi Artikel', 'Status', 'Tag'].forEach((label) => {
            const th = document.createElement('th');
            th.textContent = label;
            headerRow.appendChild(th);
        });
        thead.appendChild(headerRow);

        const tbody = document.createElement('tbody');
        items.forEach((item) => {
            const row = document.createElement('tr');
            [item.judul, item.isi, item.status, item.tag || '-'].forEach((value) => {
                const cell = document.createElement('td');
                // Data dari API selalu dimasukkan sebagai teks, bukan HTML.
                cell.textContent = value ?? '';
                row.appendChild(cell);
            });
            tbody.appendChild(row);
        });

        table.append(thead, tbody);
        list.appendChild(table);
    }

    function makePageButton(label, targetPage, disabled = false, active = false) {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.disabled = disabled;
        if (active) button.classList.add('active');
        button.addEventListener('click', () => loadArticles(targetPage));
        return button;
    }

    function renderPagination(info) {
        pagination.replaceChildren();
        if (info.total_pages <= 1) return;

        pagination.appendChild(
            makePageButton('Sebelumnya', info.current_page - 1, info.current_page <= 1)
        );

        const pageLabel = document.createElement('span');
        pageLabel.textContent = `Halaman ${info.current_page} dari ${info.total_pages}`;
        pagination.appendChild(pageLabel);

        pagination.appendChild(
            makePageButton('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages)
        );
    }

    async function loadArticles(page = 1) {
        currentPage = page;
        clearError();
        status.textContent = 'Memuat data...';
        list.replaceChildren();
        pagination.replaceChildren();

        if (activeController) activeController.abort();
        activeController = new AbortController();

        const params = new URLSearchParams({
            q: keywordInput.value.trim(),
            page: String(currentPage),
            per_page: perPageInput.value
        });

        try {
            const response = await fetch(`${apiUrl}?${params.toString()}`, {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                signal: activeController.signal
            });

            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }

            currentPage = result.pagination.current_page;
            renderArticles(result.data);
            renderPagination(result.pagination);
            status.textContent = `${result.pagination.total} artikel ditemukan.`;
        } catch (error) {
            if (error.name === 'AbortError') return;
            status.textContent = 'Data gagal dimuat.';
            showError(error.message || 'Terjadi kesalahan saat mengambil data.');
            console.error(error);
        }
    }

    keywordInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadArticles(1), 350);
    });

    perPageInput.addEventListener('change', () => loadArticles(1));

    loadArticles(1);
});
