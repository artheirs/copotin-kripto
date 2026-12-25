import Alpine from 'alpinejs';

/*
  Interaksi kecil saja: dialog, galeri foto, pilihan kendaraan bertingkat,
  dan status tombol saat form dikirim. Semua halaman tetap berfungsi tanpa JavaScript
  kecuali bagian yang memang butuh (galeri, dialog).
*/

// Data model kendaraan dikirim server lewat <script type="application/json" id="vehicle-data">.
function vehicleData() {
    const el = document.getElementById('vehicle-data');
    return el ? JSON.parse(el.textContent) : { models: [] };
}

Alpine.data('vehiclePicker', (initial = {}) => ({
    models: vehicleData().models,
    type: initial.type ?? '',
    brand: initial.brand ?? '',
    model: initial.model ?? '',
    year: initial.year ?? '',
    get brands() {
        const seen = new Map();
        this.models.filter((m) => !this.type || String(m.type) === String(this.type))
            .forEach((m) => seen.set(m.brand, m.brand_name));
        return [...seen].map(([id, name]) => ({ id, name })).sort((a, b) => a.name.localeCompare(b.name));
    },
    get modelOptions() {
        return this.models.filter((m) => (!this.type || String(m.type) === String(this.type))
            && (!this.brand || String(m.brand) === String(this.brand)));
    },
    get years() {
        const m = this.models.find((x) => String(x.id) === String(this.model));
        if (!m) return [];
        const end = m.year_end ?? new Date().getFullYear();
        const list = [];
        for (let y = end; y >= m.year_start; y--) list.push(y);
        return list;
    },
    resetBelow(level) {
        if (level === 'type') { this.brand = ''; this.model = ''; this.year = ''; }
        if (level === 'brand') { this.model = ''; this.year = ''; }
        if (level === 'model') { this.year = ''; }
    },
}));

Alpine.data('gallery', (count = 0) => ({
    active: 0,
    count,
    go(i) { this.active = (i + this.count) % this.count; },
}));

window.Alpine = Alpine;
Alpine.start();

// Dialog konfirmasi: tombol dengan data-open-dialog="id" membuka <dialog id="id">.
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-open-dialog]');
    if (opener) {
        document.getElementById(opener.dataset.openDialog)?.showModal();
        return;
    }
    const closer = event.target.closest('[data-close-dialog]');
    if (closer) {
        closer.closest('dialog')?.close();
    }
});

// Klik di luar isi dialog menutup dialog.
document.addEventListener('click', (event) => {
    if (event.target instanceof HTMLDialogElement) {
        event.target.close();
    }
});

// Tombol kirim menampilkan status memuat dan tidak bisa diklik dua kali.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.dataset.noLoading !== undefined) return;
    const button = event.submitter ?? form.querySelector('[type="submit"]');
    if (button && !button.disabled) {
        button.dataset.label = button.textContent;
        button.setAttribute('aria-busy', 'true');
        requestAnimationFrame(() => {
            button.disabled = true;
            button.textContent = button.dataset.loading ?? 'Memproses...';
        });
    }
});

// Menu akun (details) tertutup saat klik di luar atau tekan Escape.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details.menu[open]').forEach((menu) => {
        if (!menu.contains(event.target)) menu.removeAttribute('open');
    });
});
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('details.menu[open]').forEach((menu) => {
        menu.removeAttribute('open');
        menu.querySelector('summary')?.focus();
    });
});
