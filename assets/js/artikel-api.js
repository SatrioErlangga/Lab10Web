const API_URL = '/lab10_php_oop/api/artikel.php';

function setPesan(teks, tipe = 'info') {
    const pesan = document.getElementById('pesan-api');
    if (!pesan) return;
    pesan.textContent = teks;
    pesan.className = 'api-status ' + tipe;
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    if (!container) return;

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        if (!result.data || result.data.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'empty-state';
            empty.textContent = 'Belum ada artikel.';
            container.appendChild(empty);
            return;
        }

        result.data.forEach((artikel) => {
            const item = document.createElement('article');
            item.className = 'api-article-card';

            const header = document.createElement('div');
            header.className = 'api-article-header';

            const judul = document.createElement('h3');
            judul.textContent = artikel.judul;

            const meta = document.createElement('span');
            meta.className = 'api-meta';
            meta.textContent = `#${artikel.id} • ${artikel.kategori || 'Umum'} • ${artikel.tanggal || ''}`;

            header.append(judul, meta);

            const isi = document.createElement('p');
            isi.textContent = artikel.isi;

            const actions = document.createElement('div');
            actions.className = 'api-actions';

            const btnEdit = document.createElement('button');
            btnEdit.type = 'button';
            btnEdit.className = 'btn-warn btn-sm';
            btnEdit.textContent = 'Edit (PUT)';
            btnEdit.addEventListener('click', () => startEditArtikel(artikel));

            const btnDelete = document.createElement('button');
            btnDelete.type = 'button';
            btnDelete.className = 'btn-danger btn-sm';
            btnDelete.textContent = 'Hapus (DELETE)';
            btnDelete.addEventListener('click', () => deleteArtikel(artikel.id));

            actions.append(btnEdit, btnDelete);
            item.append(header, isi, actions);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function startEditArtikel(artikel) {
    document.getElementById('artikel-id').value = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('kategori').value = artikel.kategori || 'API';
    document.getElementById('isi').value = artikel.isi;

    document.getElementById('btn-submit-api').textContent = 'Update Artikel (PUT)';
    document.getElementById('btn-cancel-edit').style.display = 'inline-block';
    setPesan(`Mode edit aktif untuk artikel #${artikel.id}`, 'info');
    document.getElementById('form-artikel').scrollIntoView({ behavior: 'smooth' });
}

function resetFormMode() {
    const form = document.getElementById('form-artikel');
    if (form) form.reset();
    document.getElementById('artikel-id').value = '';
    document.getElementById('btn-submit-api').textContent = 'Simpan Artikel (POST)';
    document.getElementById('btn-cancel-edit').style.display = 'none';
}

async function deleteArtikel(id) {
    if (!confirm(`Yakin ingin menghapus artikel #${id} melalui API DELETE?`)) {
        return;
    }

    setPesan(`Menghapus artikel #${id}...`, 'info');

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' }
        });

        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }

        setPesan(result.message, 'success');
        await loadArtikel();
    } catch (error) {
        setPesan('Gagal: ' + error.message, 'error');
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikel();

    const btnRefresh = document.getElementById('btn-refresh-api');
    if (btnRefresh) {
        btnRefresh.addEventListener('click', loadArtikel);
    }

    const btnCancel = document.getElementById('btn-cancel-edit');
    if (btnCancel) {
        btnCancel.addEventListener('click', () => {
            resetFormMode();
            setPesan('Mode edit dibatalkan.', 'info');
        });
    }

    const form = document.getElementById('form-artikel');
    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const id = document.getElementById('artikel-id').value.trim();
            const payload = {
                judul: document.getElementById('judul').value.trim(),
                kategori: document.getElementById('kategori').value.trim(),
                isi: document.getElementById('isi').value.trim()
            };

            const isEdit = id !== '';
            const url = isEdit ? `${API_URL}?id=${encodeURIComponent(id)}` : API_URL;
            const method = isEdit ? 'PUT' : 'POST';

            setPesan(isEdit ? 'Memperbarui data...' : 'Mengirim data...', 'info');

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.message || `HTTP ${response.status}`);
                }

                setPesan(`${result.message} (HTTP ${response.status})`, 'success');
                resetFormMode();
                await loadArtikel();
            } catch (error) {
                setPesan('Gagal: ' + error.message, 'error');
                console.error(error);
            }
        });
    }
});
