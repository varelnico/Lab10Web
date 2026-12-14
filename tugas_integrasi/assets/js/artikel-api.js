'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('api-app');
    if (!app) return;

    const apiUrl = app.dataset.apiUrl;
    const state = document.getElementById('api-state');
    const errorBox = document.getElementById('api-error');
    const list = document.getElementById('article-list');
    const reloadButton = document.getElementById('reload-articles');
    const form = document.getElementById('article-form');
    const formState = document.getElementById('form-state');

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function renderArticles(articles) {
        list.replaceChildren();
        if (!articles.length) {
            const empty = document.createElement('p');
            empty.textContent = 'Belum ada artikel. Data masih kosong.';
            list.appendChild(empty);
            state.textContent = 'Data berhasil dimuat.';
            return;
        }

        const table = document.createElement('table');
        table.className = 'table';
        const head = document.createElement('thead');
        head.innerHTML = '<tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th></tr>';
        const body = document.createElement('tbody');

        articles.forEach((article) => {
            const row = document.createElement('tr');
            [article.judul, article.kategori || 'Tanpa kategori', article.status, article.tag || '-'].forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });
            body.appendChild(row);
        });

        table.append(head, body);
        list.appendChild(table);
        state.textContent = `${articles.length} artikel berhasil dimuat.`;
    }

    async function loadArticles() {
        clearError();
        state.textContent = 'Loading data...';
        list.replaceChildren();
        try {
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
            renderArticles(result.data || []);
        } catch (error) {
            state.textContent = 'Gagal memuat data.';
            showError(error.message || 'Tidak dapat terhubung ke server.');
        }
    }

    reloadButton.addEventListener('click', loadArticles);

    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            formState.textContent = 'Menyimpan...';
            clearError();
            const formData = new FormData(form);
            const categoryValue = formData.get('kategori_id');
            const payload = {
                judul: String(formData.get('judul') || '').trim(),
                isi: String(formData.get('isi') || '').trim(),
                kategori_id: categoryValue ? Number(categoryValue) : null,
                status: formData.get('status'),
                tag: String(formData.get('tag') || '').trim()
            };

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
                form.reset();
                formState.textContent = result.message;
                await loadArticles();
            } catch (error) {
                formState.textContent = '';
                showError(error.message || 'Artikel gagal disimpan.');
            }
        });
    }

    loadArticles();
});
