const LIST_API_URL = '/lab10_php_oop/api/artikel-list.php';

const keywordInput        = document.getElementById('keyword');
const perPageSelect       = document.getElementById('per-page');
const sortSelect          = document.getElementById('sort-order');
const listContainer       = document.getElementById('article-list');
const paginationContainer = document.getElementById('pagination');
const statusElement       = document.getElementById('status');

let currentPage   = 1;
let debounceTimer = null;

async function loadArticles(page = 1) {
    if (!listContainer || !statusElement) return;

    currentPage = page;
    const keyword = keywordInput ? keywordInput.value.trim() : '';
    const perPage = perPageSelect ? perPageSelect.value : '10';
    const sort    = sortSelect ? sortSelect.value : 'terbaru';

    statusElement.textContent = 'Memuat data...';
    statusElement.className = 'ajax-status loading';

    const params = new URLSearchParams({
        q: keyword,
        page: String(currentPage),
        per_page: String(perPage),
        sort: sort
    });

    try {
        const response = await fetch(`${LIST_API_URL}?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Permintaan gagal');
        }

        renderArticles(result.data);
        renderPagination(result.pagination);

        const info = result.pagination;
        if (info.total === 0) {
            statusElement.textContent = keyword
                ? `0 data ditemukan untuk kata kunci "${keyword}".`
                : '0 data ditemukan.';
            statusElement.className = 'ajax-status';
        } else {
            const pageInfo = info.total_pages > 0
                ? ` (Halaman ${info.current_page} dari ${info.total_pages})`
                : '';
            statusElement.textContent = `${info.total} data ditemukan${pageInfo}.`;
            statusElement.className = 'ajax-status ready';
        }
    } catch (error) {
        listContainer.replaceChildren();
        const errBox = document.createElement('div');
        errBox.className = 'alert-error';
        errBox.textContent = 'Data gagal dimuat. Pastikan server dan endpoint API berjalan.';
        listContainer.appendChild(errBox);

        if (paginationContainer) paginationContainer.replaceChildren();
        statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
        statusElement.className = 'ajax-status error';
        console.error(error);
    }
}

function renderArticles(items) {
    listContainer.replaceChildren();
    const isLoggedIn = listContainer.dataset.loggedIn === '1';

    if (!items || items.length === 0) {
        const empty = document.createElement('p');
        empty.className = 'empty-state';
        empty.textContent = 'Data tidak ditemukan.';
        listContainer.appendChild(empty);
        return;
    }

    items.forEach((item) => {
        const article = document.createElement('article');
        article.className = 'api-article-card';

        const header = document.createElement('div');
        header.className = 'api-article-header';

        const title = document.createElement('h3');
        // textContent mencegah teks dari server dieksekusi sebagai HTML (anti-XSS)
        title.textContent = item.judul;

        const meta = document.createElement('span');
        meta.className = 'api-meta';
        meta.textContent = `#${item.id} • ${item.kategori || 'Umum'} • ${item.status || 'Publish'} • ${item.tanggal || ''}`;

        header.append(title, meta);

        const excerpt = document.createElement('p');
        excerpt.textContent = item.isi;

        article.append(header, excerpt);

        if (isLoggedIn) {
            const actions = document.createElement('div');
            actions.className = 'api-actions';

            const editLink = document.createElement('a');
            editLink.href = `/lab10_php_oop/artikel/ubah?id=${encodeURIComponent(item.id)}`;
            editLink.className = 'btn-warn btn-sm';
            editLink.textContent = 'Ubah';

            const delLink = document.createElement('a');
            delLink.href = `/lab10_php_oop/artikel/hapus?id=${encodeURIComponent(item.id)}`;
            delLink.className = 'btn-danger btn-sm';
            delLink.textContent = 'Hapus';
            delLink.addEventListener('click', (e) => {
                if (!confirm(`Yakin ingin menghapus artikel "${item.judul}"?`)) {
                    e.preventDefault();
                }
            });

            actions.append(editLink, delLink);
            article.appendChild(actions);
        }

        listContainer.appendChild(article);
    });
}

function renderPagination(info) {
    if (!paginationContainer) return;
    paginationContainer.replaceChildren();
    if (!info || info.total_pages <= 1) return;

    const prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'page-btn';
    prev.textContent = 'Sebelumnya';
    prev.disabled = info.current_page <= 1;
    prev.addEventListener('click', () => loadArticles(info.current_page - 1));
    paginationContainer.appendChild(prev);

    // Tombol bernomor (Tantangan Pengembangan Praktikum 13)
    for (let i = 1; i <= info.total_pages; i++) {
        const numBtn = document.createElement('button');
        numBtn.type = 'button';
        numBtn.className = i === info.current_page ? 'page-btn active' : 'page-btn';
        numBtn.textContent = String(i);
        numBtn.disabled = i === info.current_page;
        numBtn.addEventListener('click', () => loadArticles(i));
        paginationContainer.appendChild(numBtn);
    }

    const label = document.createElement('span');
    label.className = 'page-label';
    label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;
    paginationContainer.appendChild(label);

    const next = document.createElement('button');
    next.type = 'button';
    next.className = 'page-btn';
    next.textContent = 'Berikutnya';
    next.disabled = info.current_page >= info.total_pages;
    next.addEventListener('click', () => loadArticles(info.current_page + 1));
    paginationContainer.appendChild(next);
}

if (keywordInput) {
    keywordInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            loadArticles(1); // Kata kunci baru selalu dimulai dari halaman pertama
        }, 350);
    });
}

if (perPageSelect) {
    perPageSelect.addEventListener('change', () => loadArticles(1));
}

if (sortSelect) {
    sortSelect.addEventListener('change', () => loadArticles(1));
}

// Muat data awal
document.addEventListener('DOMContentLoaded', () => {
    loadArticles(1);
});
