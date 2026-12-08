import { initSpatialDepthHero } from './spatial-hero';

function initMobileMenu() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-menu-drawer');
    if (!toggleBtn || !drawer) return;

    const setOpen = (open) => {
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        drawer.classList.toggle('hidden', !open);
    };

    toggleBtn.addEventListener('click', () => {
        const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
        setOpen(!isOpen);
    });

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            toggleBtn.focus();
        }
    });
}

function initKaryaFilter() {
    const grid = document.getElementById('karya-grid');
    const loadingState = document.getElementById('karya-loading');
    const emptyState = document.getElementById('karya-empty');
    const errorState = document.getElementById('karya-error');
    const jurusanSelect = document.getElementById('filter-jurusan');
    const searchInput = document.getElementById('filter-search');
    const tipeButtons = Array.from(document.querySelectorAll('[data-filter-tipe]'));
    const resetButtons = Array.from(document.querySelectorAll('[data-reset-filter]'));
    const retryBtn = document.getElementById('karya-retry-btn');
    const jurusanShortcuts = Array.from(document.querySelectorAll('[data-select-jurusan]'));

    if (!grid || !loadingState || !emptyState || !errorState) return;

    let activeTipe = '';
    let activeJurusan = jurusanSelect ? jurusanSelect.value : '';
    let activeSearch = searchInput ? searchInput.value.trim() : '';
    let debounceTimer = null;

    function showState(mode) {
        grid.classList.toggle('hidden', mode !== 'grid');
        loadingState.classList.toggle('hidden', mode !== 'loading');
        emptyState.classList.toggle('hidden', mode !== 'empty');
        errorState.classList.toggle('hidden', mode !== 'error');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function formatRupiah(value) {
        const num = Number(value) || 0;
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
        }).format(num);
    }

    function renderCards(items) {
        if (!Array.isArray(items) || items.length === 0) {
            grid.innerHTML = '';
            showState('empty');
            return;
        }

        grid.innerHTML = items
            .map((item) => {
                const imgMarkup = item.gambar_url
                    ? `<img src="${escapeHtml(item.gambar_url)}" alt="${escapeHtml(item.nama_produk)}" width="640" height="420" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />`
                    : `<div class="flex h-full w-full items-center justify-center bg-stone-100 text-xs font-medium uppercase tracking-wider text-stone-500">[FOTO KARYA]</div>`;

                const stokText =
                    item.tipe_produk === 'fisik'
                        ? `Stok: ${Number(item.stok)}`
                        : item.tipe_produk === 'digital'
                          ? 'File Digital'
                          : 'Layanan Jasa';

                return `
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition-all hover:border-orange-300 hover:shadow-md">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-stone-100">
                            ${imgMarkup}
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2 text-xs text-stone-500">
                                <span class="font-semibold text-orange-700">${escapeHtml(item.kode_jurusan)}</span>
                                <span>${escapeHtml(stokText)}</span>
                            </div>
                            <h3 class="mt-2 text-lg font-semibold text-stone-900">${escapeHtml(item.nama_produk)}</h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-stone-600">${escapeHtml(item.deskripsi)}</p>
                            <div class="mt-auto flex items-center justify-between gap-3 pt-5">
                                <span class="text-base font-semibold text-stone-900">${formatRupiah(item.harga)}</span>
                                <a href="${escapeHtml(item.detail_url)}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-orange-700">
                                    Lihat &amp; Pesan
                                </a>
                            </div>
                        </div>
                    </article>
                `;
            })
            .join('');

        showState('grid');
    }

    async function fetchKarya() {
        showState('loading');
        const params = new URLSearchParams();
        if (activeJurusan) params.set('jurusan', activeJurusan);
        if (activeTipe) params.set('tipe', activeTipe);
        if (activeSearch) params.set('q', activeSearch);

        try {
            const res = await fetch(`/api/karya?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }
            const data = await res.json();
            renderCards(data.items || []);
        } catch (_err) {
            showState('error');
        }
    }

    function updateTipeButtons() {
        tipeButtons.forEach((btn) => {
            const val = btn.dataset.filterTipe || '';
            const selected = val === activeTipe;
            btn.setAttribute('aria-pressed', selected ? 'true' : 'false');
            btn.className = selected
                ? 'min-h-[44px] rounded-lg bg-orange-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800'
                : 'min-h-[44px] rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition-colors hover:border-orange-500 hover:text-orange-700';
        });
    }

    if (jurusanSelect) {
        jurusanSelect.addEventListener('change', () => {
            activeJurusan = jurusanSelect.value;
            fetchKarya();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            activeSearch = searchInput.value.trim();
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchKarya, 250);
        });
    }

    tipeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeTipe = btn.dataset.filterTipe || '';
            updateTipeButtons();
            fetchKarya();
        });
    });

    resetButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeJurusan = '';
            activeTipe = '';
            activeSearch = '';
            if (jurusanSelect) jurusanSelect.value = '';
            if (searchInput) searchInput.value = '';
            updateTipeButtons();
            fetchKarya();
        });
    });

    if (retryBtn) {
        retryBtn.addEventListener('click', fetchKarya);
    }

    jurusanShortcuts.forEach((btn) => {
        btn.addEventListener('click', () => {
            const kode = btn.dataset.selectJurusan || '';
            activeJurusan = kode;
            if (jurusanSelect) jurusanSelect.value = kode;
            fetchKarya();
            const target = document.getElementById('karya');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initSpatialDepthHero();
    initMobileMenu();
    initKaryaFilter();
});
