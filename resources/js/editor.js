// In-page editor (route /edit). Loaded only for signed-in editors.
//
// The page is the real public page drawn with extra markup:
//  - text that can be edited carries data-edit="path.lang" and data-raw
//  - cards / questions / entries carry small toolbars that call $store.cms
// Every change is sent to /cms/op, validated and stored in the draft on the
// server. Nothing here is trusted: the browser only says what it wants done.

import Alpine from 'alpinejs';

const cfg = window.__CMS__ ?? {};
const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

const ICONS = [
    ['icons/bowl', 'Mangkuk'],
    ['icons/talk', 'Percakapan'],
    ['icons/chat', 'Chat'],
    ['icons/book', 'Buku'],
    ['icons/calendar', 'Kalender'],
];
const TOPICS = [
    ['session', 'Jadwal terapi'],
    ['consult', 'Konsultasi'],
    ['preparation', 'Persiapan kunjungan'],
    ['product', 'Produk (Kopi Balur)'],
    ['general', 'Pertanyaan umum'],
];

/** Unit suggestions: [Indonesian, English]. Anything else typed is used for both languages. */
const UNITS = [['/ sesi', '/ session'], ['/ paket', '/ package'], ['/ orang', '/ person'], ['/ jam', '/ hour'], ['/ hari', '/ day']];

/** "350000" -> "350.000" (digits only in, grouped for reading). */
const groupDigits = (digits) => (digits ? Number(digits).toLocaleString('id-ID') : '');
const onlyDigits = (text) => String(text ?? '').replace(/\D/g, '').replace(/^0+/, '').slice(0, 10);

const PANEL_TITLES = {
    image: 'Gambar',
    picker: 'Pustaka media',
    item: 'Pengaturan',
    newcard: 'Tambah kartu harga',
    newjournal: 'Tambah entri jurnal',
    photos: 'Foto & video',
    publish: 'Terbitkan perubahan',
};

/** Same formatting as the server's i18n_format(), for showing text after an edit. */
function formatText(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML.replace(/\n/g, '<br>').replace(/\|/g, ' <br class="br-d">');
}

Alpine.store('cms', {
    ...cfg,
    icons: ICONS,
    topics: TOPICS,
    status: 'Siap mengedit',
    toast: null,
    toastTimer: null,

    panel: null,
    returnTo: null,
    reloadOnClose: false,

    // image panel / picker
    image: { path: '', src: '', alt: { en: '', id: '' } },
    media: [],
    pending: null,
    pickKind: 'image',
    uploading: false,

    // item panel
    item: { collection: '', id: '' },
    form: {},
    units: UNITS,

    // new price card panel
    card: {},
    cardAfter: null,
    cardBusy: false,

    // new journal entry panel
    entry: {},
    entryAfter: null,
    entryBusy: false,

    // publish panel
    result: null,
    checking: false,
    ack: false,
    note: '',
    publishing: false,

    get panelTitle() {
        return PANEL_TITLES[this.panel] ?? '';
    },

    get pickable() {
        return this.media.filter((m) => m.kind === this.pickKind);
    },

    // ---- plumbing ------------------------------------------------------------

    say(text, type = 'ok', reload = false) {
        clearTimeout(this.toastTimer);
        this.toast = { text, type, reload };
        if (!reload) this.toastTimer = setTimeout(() => (this.toast = null), type === 'error' ? 6000 : 2500);
    },

    async request(method, url, body, isForm = false) {
        const res = await fetch(url, {
            method,
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
                ...(body && !isForm ? { 'Content-Type': 'application/json' } : {}),
            },
            body: body ? (isForm ? body : JSON.stringify(body)) : undefined,
            credentials: 'same-origin',
        });
        let data = {};
        try { data = await res.json(); } catch (e) { /* not JSON */ }
        if (!res.ok) {
            const message = data.message
                ?? (data.errors ? Object.values(data.errors).flat().join(' ') : null)
                ?? (res.status === 419 ? 'Sesi habis. Muat ulang halaman.' : 'Terjadi kesalahan.');
            const err = new Error(message);
            err.status = res.status;
            throw err;
        }
        return data;
    },

    /** Send one edit. Resolves with the server answer, or null if it was refused. */
    async op(payload, { quiet = false } = {}) {
        this.status = 'Menyimpan…';
        try {
            const data = await this.request('POST', this.urls.op, { ...payload, rev: this.rev });
            this.rev = data.rev;
            this.dirty = data.dirty;
            if (data.photos) this.photos = data.photos;
            if (data.video) this.video = data.video;
            this.status = 'Tersimpan di draf';
            if (data.reload && !quiet) {
                this.status = 'Memperbarui halaman…';
                location.reload();
            } else if (data.reload) {
                this.reloadOnClose = true;
            }
            return data;
        } catch (err) {
            this.status = 'Gagal menyimpan';
            this.say(err.message, 'error', err.status === 409);
            return null;
        }
    },

    saveText(path, value) {
        return this.op({ op: 'set', path, value }, { quiet: true });
    },

    // ---- section and list tools ------------------------------------------------

    hide(path, hidden) {
        return this.op({ op: 'hide', path, hidden });
    },

    move(path, dir) {
        return this.op({ op: 'move', path, dir });
    },

    add(collection, after = null) {
        return this.op({ op: 'insert', path: collection, after });
    },

    remove(path) {
        if (!confirm('Hapus item ini dari draf? Versi yang sudah terbit tidak berubah, dan item ini bisa dipulihkan lewat Riwayat.')) return;
        return this.op({ op: 'remove', path });
    },

    // ---- panels ------------------------------------------------------------------

    openPanel(name) {
        this.panel = name;
    },

    closePanel() {
        if (!this.panel) return;
        if (this.panel === 'picker' && this.returnTo) {
            this.panel = this.returnTo;
            this.returnTo = null;
            return;
        }
        this.panel = null;
        if (this.reloadOnClose) {
            this.reloadOnClose = false;
            location.reload();
        }
    },

    openImage(btn) {
        const data = JSON.parse(btn.dataset.cmsImage);
        this.image = { path: data.path, src: data.src, alt: { en: data.alt.en, id: data.alt.id } };
        this.panel = 'image';
    },

    openPhotos() {
        this.panel = 'photos';
    },

    openItem(collection, id) {
        const el = document.querySelector(`[data-cms-id="${CSS.escape(id)}"][data-cms-item]`);
        if (!el) return;
        const d = JSON.parse(el.dataset.cmsItem);
        this.item = { collection, id };
        if (collection === 'pricing.services') {
            this.form = {
                ask: d.price === null,
                price: d.price === null ? '' : String(d.price),
                priceText: d.price === null ? '' : groupDigits(String(d.price)),
                sample: !!d.sample,
                icon: d.icon,
                topic: d.topic,
            };
        } else if (collection === 'research.items') {
            this.form = { pdf: d.pdf };
        } else {
            this.form = { initial: !!d.initial, action: d.action || '' };
        }
        this.panel = 'item';
    },

    /** Rupiah input: keeps only digits, shows them grouped ("350.000"). `box` is the object holding price + priceText. */
    typePrice(box, text) {
        const digits = onlyDigits(text);
        box.price = digits;
        box.priceText = groupDigits(digits);
    },

    newCard(after = null) {
        this.cardAfter = after;
        this.card = {
            name_id: '', name_en: '', price: '', priceText: '', ask: false,
            unit: '/ sesi', desc_id: '', desc_en: '', icon: ICONS[0][0], topic: 'session', more: false,
        };
        this.panel = 'newcard';
    },

    async saveCard() {
        const c = this.card;
        if (!c.name_id.trim() && !c.name_en.trim()) {
            this.say('Isi judul kartu dulu.', 'error');
            return;
        }
        if (!c.ask && !c.price) {
            this.say('Isi harga, atau centang "Tanyakan tarif".', 'error');
            return;
        }
        const unit = this.units.find((u) => u[0] === c.unit.trim()) ?? [c.unit.trim(), c.unit.trim()];
        this.cardBusy = true;
        const data = await this.op({
            op: 'insert',
            path: 'pricing.services',
            after: this.cardAfter,
            fields: {
                name: { id: c.name_id, en: c.name_en },
                price: c.ask ? null : Number(c.price),
                unit: { id: unit[0], en: unit[1] },
                description: { id: c.desc_id, en: c.desc_en },
                icon: c.icon,
                topic: c.topic,
            },
        });
        this.cardBusy = false;
        if (data) this.panel = null;
    },

    // ---- journal entries -------------------------------------------------------------------

    fileSize(bytes) {
        if (!bytes) return '';
        return bytes >= 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`;
    },

    newEntry(after = null) {
        this.entryAfter = after;
        this.entry = { title_id: '', title_en: '', meta: '', file: null, fileName: '' };
        this.panel = 'newjournal';
    },

    pickEntryFile(event) {
        const file = event.target.files?.[0] ?? null;
        this.entry.file = file;
        this.entry.fileName = file ? file.name : '';
    },

    async saveEntry() {
        const e = this.entry;
        if (!e.title_id.trim() && !e.title_en.trim()) {
            this.say('Isi judul entri dulu.', 'error');
            return;
        }
        this.entryBusy = true;
        try {
            let mediaId = null;
            if (e.file) {
                const body = new FormData();
                body.append('file', e.file);
                const up = await this.request('POST', this.urls.media, body, true);
                if (up.media.kind !== 'pdf') throw new Error('Berkas harus PDF.');
                mediaId = up.media.id;
            }
            const meta = e.meta.trim();
            const data = await this.op({
                op: 'insert',
                path: 'research.items',
                after: this.entryAfter,
                media_id: mediaId,
                fields: { title: { id: e.title_id, en: e.title_en }, meta: { id: meta, en: meta } },
            });
            if (data) this.panel = null;
        } catch (err) {
            this.say(err.message, 'error');
        } finally {
            this.entryBusy = false;
        }
    },

    async removePdf() {
        if (!confirm('Lepas PDF dari entri ini? Berkasnya tetap ada di pustaka media.')) return;
        await this.op({ op: 'pdf', path: `research.items.@${this.item.id}` });
    },

    async saveItem() {
        const base = `${this.item.collection}.@${this.item.id}`;
        const f = this.form;
        const ops = [];
        if (this.item.collection === 'pricing.services') {
            ops.push({ path: `${base}.price`, value: f.ask || f.price === '' ? null : Number(f.price) });
            ops.push({ path: `${base}.sample`, value: f.sample });
            ops.push({ path: `${base}.icon`, value: f.icon });
            ops.push({ path: `${base}.topic`, value: f.topic });
        } else {
            ops.push({ path: `${base}.action`, value: f.action || null });
            if (f.initial) ops.push({ path: 'faq.initial', value: this.item.id });
        }
        for (const o of ops) {
            const ok = await this.op({ op: 'set', ...o }, { quiet: true });
            if (!ok) return;
        }
        location.reload();
    },

    // ---- media ------------------------------------------------------------------------

    async loadMedia() {
        try {
            const data = await this.request('GET', this.urls.media);
            this.media = data.media;
        } catch (err) {
            this.say(err.message, 'error');
        }
    },

    /** Open the media library for one purpose: image, video, poster, photo-add, photo-replace. */
    pickFor(purpose, path) {
        this.pending = { purpose, path };
        this.pickKind = purpose === 'video' ? 'video' : purpose === 'pdf' ? 'pdf' : 'image';
        this.returnTo = this.panel;
        this.panel = 'picker';
        this.loadMedia();
    },

    async upload(event) {
        const file = event.target.files?.[0];
        if (!file) return;
        const body = new FormData();
        body.append('file', file);
        this.uploading = true;
        try {
            const data = await this.request('POST', this.urls.media, body, true);
            this.media.unshift(data.media);
            event.target.value = '';
            await this.choose(data.media);
        } catch (err) {
            this.say(err.message, 'error');
        } finally {
            this.uploading = false;
        }
    },

    async choose(m) {
        const { purpose, path } = this.pending ?? {};
        if (!purpose) return;
        const back = this.returnTo;

        if (purpose === 'image') {
            await this.op({ op: 'image', path, media_id: m.id });
        } else if (purpose === 'video') {
            const ok = await this.op({ op: 'video', media_id: m.id }, { quiet: true });
            if (ok) this.afterPick(back);
        } else if (purpose === 'poster') {
            const ok = await this.op({ op: 'image', path, media_id: m.id }, { quiet: true });
            if (ok) this.afterPick(back);
        } else if (purpose === 'photo-add') {
            const ok = await this.op({ op: 'insert', path: 'photos', media_id: m.id }, { quiet: true });
            if (ok) this.afterPick(back);
        } else if (purpose === 'pdf') {
            await this.op({ op: 'pdf', path, media_id: m.id });
        } else if (purpose === 'photo-replace') {
            const ok = await this.op({ op: 'image', path, media_id: m.id }, { quiet: true });
            if (ok) this.afterPick(back);
        }
    },

    afterPick(back) {
        this.pending = null;
        this.returnTo = null;
        this.panel = back;
        this.reloadOnClose = true;
    },

    // ---- photo manager ------------------------------------------------------------------

    async savePhoto(photo, field, value) {
        const ok = await this.op({ op: 'set', path: `photos.@${photo.id}.${field}`, value }, { quiet: true });
        if (ok) this.reloadOnClose = true;
    },

    async photoMove(photo, dir) {
        const ok = await this.op({ op: 'move', path: `photos.@${photo.id}`, dir }, { quiet: true });
        if (ok) this.reloadOnClose = true;
    },

    async photoHide(photo) {
        const ok = await this.op({ op: 'hide', path: `photos.@${photo.id}`, hidden: !photo.hidden }, { quiet: true });
        if (ok) this.reloadOnClose = true;
    },

    async photoRemove(photo) {
        if (!confirm('Hapus foto ini dari draf?')) return;
        const ok = await this.op({ op: 'remove', path: `photos.@${photo.id}` }, { quiet: true });
        if (ok) this.reloadOnClose = true;
    },

    async videoToggle(enabled) {
        const ok = await this.op({ op: 'set', path: 'gallery.video.enabled', value: enabled }, { quiet: true });
        if (ok) this.reloadOnClose = true;
    },

    // ---- publish and site controls ------------------------------------------------------------

    async openPublish() {
        this.panel = 'publish';
        this.result = null;
        this.ack = false;
        this.checking = true;
        try {
            this.result = await this.request('GET', this.urls.check);
        } catch (err) {
            this.say(err.message, 'error');
            this.panel = null;
        } finally {
            this.checking = false;
        }
    },

    async publish() {
        this.publishing = true;
        try {
            const data = await this.request('POST', this.urls.publish, { note: this.note, acknowledge: this.ack });
            this.say(`Terbit sebagai versi ${data.version}`);
            setTimeout(() => location.reload(), 700);
        } catch (err) {
            this.say(err.message, 'error');
        } finally {
            this.publishing = false;
        }
    },

    async discard() {
        if (!confirm('Buang semua perubahan di draf dan kembali ke versi yang sedang terbit?')) return;
        try {
            await this.request('POST', this.urls.discard, {});
            location.reload();
        } catch (err) {
            this.say(err.message, 'error');
        }
    },

    async toggleMaintenance() {
        const next = !this.maintenance;
        const msg = next
            ? 'Aktifkan mode pemeliharaan? Pengunjung akan melihat halaman pemeliharaan. Editor yang sedang masuk tetap bisa melihat situs.'
            : 'Matikan mode pemeliharaan dan buka kembali situs untuk pengunjung?';
        if (!confirm(msg)) return;
        try {
            const data = await this.request('POST', this.urls.maintenance, { enabled: next });
            this.maintenance = data.enabled;
            this.say(data.enabled ? 'Mode pemeliharaan aktif' : 'Situs dibuka kembali');
        } catch (err) {
            this.say(err.message, 'error');
        }
    },
});

// ==========================================================================
// In-place text editing
// ==========================================================================

let active = null; // { el, original, raw }

function startEdit(el) {
    if (active?.el === el) return;
    if (active) finishEdit(true);

    const raw = el.dataset.raw ?? el.textContent;
    active = { el, raw };
    el.classList.add('is-editing');
    el.textContent = raw;
    el.contentEditable = 'plaintext-only';
    if (el.contentEditable !== 'plaintext-only') el.contentEditable = 'true';
    el.focus();

    const range = document.createRange();
    range.selectNodeContents(el);
    const sel = getSelection();
    sel.removeAllRanges();
    sel.addRange(range);
    Alpine.store('cms').status = 'Mengedit… Enter = selesai, Shift+Enter = baris baru, Esc = batal';
}

async function finishEdit(commit) {
    if (!active) return;
    const { el, raw } = active;
    active = null;

    const value = el.innerText.replace(/ /g, ' ').replace(/\n+$/g, '').trim();
    el.contentEditable = 'false';
    el.removeAttribute('contenteditable');
    el.classList.remove('is-editing');

    if (!commit || value === raw) {
        el.innerHTML = formatText(raw);
        Alpine.store('cms').status = 'Siap mengedit';
        return;
    }

    el.innerHTML = formatText(value);
    el.classList.add('is-saving');
    const ok = await Alpine.store('cms').saveText(el.dataset.edit, value);
    el.classList.remove('is-saving');
    if (ok) {
        el.dataset.raw = value;
    } else {
        el.innerHTML = formatText(raw);
    }
}

document.addEventListener('click', (e) => {
    const target = e.target;
    if (!(target instanceof Element)) return;

    // Text: edit in place instead of triggering the button or link it sits in.
    const text = target.closest('[data-edit]');
    if (text && !target.closest('.cms-ui')) {
        e.preventDefault();
        e.stopPropagation();
        startEdit(text);
        return;
    }

    // The price opens the card settings.
    const open = target.closest('[data-cms-open]');
    if (open) {
        e.preventDefault();
        e.stopPropagation();
        const [collection, id] = open.dataset.cmsOpen.split('|');
        Alpine.store('cms').openItem(collection, id);
        return;
    }

    // Controls that should keep working while editing.
    if (target.closest('.cms-ui, .lang, .burger, .menu-scrim, .mobile-menu, .dots, .faq-item h3 button, dialog')) return;
    if (target.closest('a[href^="#"]')) return;

    // Everything else that would open a dialog, leave the page or send a message is paused.
    if (target.closest('button, a, .photo-tile, .poster')) {
        e.preventDefault();
        e.stopPropagation();
        Alpine.store('cms').say('Mode edit: tombol ini dinonaktifkan. Klik teksnya untuk mengubah.', 'ok');
    }
}, true);

document.addEventListener('keydown', (e) => {
    if (!active || e.target !== active.el) return;

    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        active.el.blur();
    } else if (e.key === 'Escape') {
        e.preventDefault();
        e.stopPropagation();
        finishEdit(false);
    } else if (e.key === ' ') {
        // A space inside a button would "click" it instead of typing. Insert it ourselves.
        e.preventDefault();
        document.execCommand('insertText', false, ' ');
    }
    e.stopPropagation();
}, true);

document.addEventListener('focusout', (e) => {
    if (active && e.target === active.el) finishEdit(true);
});

// Keep page content clear of the fixed bar, whatever height it wraps to.
const bar = document.querySelector('.cms-bar');
if (bar) {
    const sync = () => document.documentElement.style.setProperty('--cms-bar', `${bar.offsetHeight}px`);
    new ResizeObserver(sync).observe(bar);
    sync();
}

// Warn before leaving mid-edit.
window.addEventListener('beforeunload', (e) => {
    if (active) {
        e.preventDefault();
        e.returnValue = '';
    }
});
