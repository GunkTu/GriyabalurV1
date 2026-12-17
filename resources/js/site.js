// Behaviour for the public site: language, header, FAQ, dialogs, gallery, message drafts.
// Content comes from the server (SiteContent) as `cfg`. Nothing typed into a
// message draft is stored, logged or sent anywhere (PRD section 3, FR-13).

const SPY_SECTIONS = ['about', 'pricing', 'therapy', 'facilities', 'gallery', 'kopi', 'research', 'visit'];
// The FAQ belongs to the "Pricing" menu entry (design 6.1).
const SPY_MENU = { therapy: 'pricing', visit: '' };

export default (cfg) => ({
    lang: document.documentElement.lang === 'id' ? 'id' : 'en',
    menuOpen: false,
    scrolled: false,
    spy: '',
    faq: cfg.faqInitial ?? null,
    room: 0,

    // dialog state
    dlg: null,
    msg: '',
    msgEdited: false,
    copyState: '',
    photoIndex: 0,
    trigger: null,
    touch: null,
    ticking: false,

    // content
    ui: cfg.ui,
    topics: cfg.topics,
    photos: cfg.photos,
    video: cfg.video,
    story: cfg.story,
    journal: cfg.journal,
    place: cfg.place,
    phoneDisplay: cfg.phoneDisplay,
    whatsapp: cfg.whatsapp,
    verified: cfg.verified,
    maxLength: cfg.maxLength,

    init() {
        this.applyLang();
        this.onScroll();
        this.watchReveal();
        this.$watch('menuOpen', () => this.syncLock());
    },

    get reduceMotion() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    },

    // ---- language -------------------------------------------------------

    t(pair) {
        return pair ? (pair[this.lang] ?? pair.en) : '';
    },

    setLang(lang) {
        if (lang === this.lang) return;
        const previousDraft = this.dlg?.kind === 'wa' ? this.draft(this.dlg.topic) : null;
        this.lang = lang;
        try { sessionStorage.setItem('mertasariLang', lang); } catch (e) { /* storage blocked */ }
        this.applyLang();
        // A new draft follows the language, but never overwrites text the visitor edited.
        if (this.dlg?.kind === 'wa' && !this.msgEdited && this.msg === previousDraft) {
            this.msg = this.draft(this.dlg.topic);
        }
    },

    applyLang() {
        document.documentElement.lang = this.lang;
        if (cfg.title) document.title = this.t(cfg.title);
        document.querySelectorAll('[data-i18n]').forEach((el) => {
            let map;
            try { map = JSON.parse(el.dataset.i18n); } catch (e) { return; }
            for (const [attr, [en, id]] of Object.entries(map)) {
                el.setAttribute(attr, this.lang === 'id' ? id : en);
            }
        });
    },

    // ---- header, scrolling ---------------------------------------------

    onScroll() {
        this.scrolled = window.scrollY > 24;
        if (this.ticking) return;
        this.ticking = true;
        requestAnimationFrame(() => {
            this.ticking = false;
            this.updateSpy();
        });
    },

    onResize() {
        if (window.innerWidth > 920) this.menuOpen = false;
        this.onRoomsScroll();
    },

    updateSpy() {
        const line = (document.querySelector('.site-header')?.offsetHeight ?? 80) + 80;
        let current = '';
        for (const id of SPY_SECTIONS) {
            const el = document.getElementById(id);
            if (el && el.getBoundingClientRect().top <= line) current = id;
        }
        this.spy = current in SPY_MENU ? SPY_MENU[current] : current;
    },

    watchReveal() {
        const items = document.querySelectorAll('.reveal');
        if (this.reduceMotion || !('IntersectionObserver' in window)) {
            items.forEach((el) => el.classList.add('in'));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px 100px 0px' });
        items.forEach((el) => io.observe(el));
    },

    syncLock() {
        document.documentElement.classList.toggle('lock', this.menuOpen || this.dlg !== null);
    },

    // ---- FAQ -------------------------------------------------------------

    toggleFaq(key) {
        this.faq = this.faq === key ? null : key;
    },

    // ---- facilities slider (phones) ---------------------------------------

    onRoomsScroll() {
        const el = this.$refs.rooms;
        const first = el?.children[0];
        if (!first || el.children.length < 2) return;
        const gap = parseFloat(getComputedStyle(el).columnGap) || 0;
        const i = Math.round(el.scrollLeft / (first.offsetWidth + gap));
        this.room = Math.max(0, Math.min(el.children.length - 1, i));
    },

    goRoom(i) {
        const el = this.$refs.rooms;
        const child = el?.children[i];
        if (!child) return;
        const pad = parseFloat(getComputedStyle(el).paddingLeft) || 0;
        el.scrollTo({ left: child.offsetLeft - pad, behavior: this.reduceMotion ? 'auto' : 'smooth' });
        this.room = i;
    },

    // ---- dialogs ---------------------------------------------------------

    open(state, ev) {
        this.trigger = ev?.currentTarget ?? document.activeElement;
        this.dlg = state;
        this.syncLock();
        this.$nextTick(() => {
            const popup = this.$refs.popup;
            if (!popup.open) popup.showModal();
            popup.querySelector('.dlg-body')?.scrollTo(0, 0);
        });
    },

    closeDialog() {
        if (this.$refs.popup.open) this.$refs.popup.close();
        else this.afterClose();
    },

    afterClose() {
        // Stop and release the video before its element is removed.
        const player = this.$refs.player;
        if (player) {
            player.pause();
            player.removeAttribute('src');
            player.load();
        }
        this.dlg = null;
        this.msg = '';
        this.msgEdited = false;
        this.copyState = '';
        this.syncLock();

        const origin = this.trigger;
        this.trigger = null;
        this.$nextTick(() => {
            const burger = this.$refs.burger;
            const target = origin && origin.isConnected && origin.offsetParent !== null ? origin : burger;
            target?.focus({ preventScroll: true });
        });
    },

    openStory(ev) {
        this.open({ kind: 'story' }, ev);
    },

    openJournal(id, ev) {
        this.open({ kind: 'journal', id }, ev);
    },

    get journalItem() {
        return this.journal.find((j) => j.id === this.dlg?.id) ?? this.journal[0];
    },

    // ---- photos and video --------------------------------------------------

    openPhoto(target, ev) {
        const index = typeof target === 'number' ? target : this.photos.findIndex((p) => p.id === target);
        if (index < 0 || !this.photos.length) return;
        this.photoIndex = index;
        this.open({ kind: 'photo' }, ev);
    },

    get photo() {
        return this.photos[this.photoIndex];
    },

    step(n) {
        const len = this.photos.length;
        if (len < 2) return;
        this.photoIndex = (this.photoIndex + n + len) % len;
    },

    swipeStart(e) {
        const p = e.changedTouches?.[0];
        this.touch = p ? { x: p.clientX, y: p.clientY } : null;
    },

    swipeEnd(e) {
        const p = e.changedTouches?.[0];
        if (!this.touch || !p || this.dlg?.kind !== 'photo') return;
        const dx = p.clientX - this.touch.x;
        const dy = p.clientY - this.touch.y;
        this.touch = null;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.3) this.step(dx < 0 ? 1 : -1);
    },

    openVideo(ev) {
        if (!this.video) return;
        this.open({ kind: 'video' }, ev);
        // Playback starts only after the visitor opens the player. If autoplay is
        // blocked the native controls stay available.
        this.$nextTick(() => this.$nextTick(() => this.$refs.player?.play?.().catch(() => {})));
    },

    // ---- WhatsApp draft ----------------------------------------------------

    draft(topic) {
        return this.t(this.topics[topic].draft);
    },

    openWa(topic, ev, swap = false) {
        if (!this.topics[topic]) return;
        this.msg = this.draft(topic);
        this.msgEdited = false;
        this.copyState = '';
        if (swap && this.$refs.popup.open) {
            this.dlg = { kind: 'wa', topic };
            this.$nextTick(() => this.$refs.popup.querySelector('.dlg-body')?.scrollTo(0, 0));
            return;
        }
        this.open({ kind: 'wa', topic }, ev);
    },

    get hasDraft() {
        return this.msg.trim().length > 0;
    },

    get canCopy() {
        return this.hasDraft;
    },

    get canOpen() {
        return this.verified && this.hasDraft && /^\d{8,15}$/.test(this.whatsapp);
    },

    get waHref() {
        return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(this.msg)}`;
    },

    async copyDraft() {
        if (!this.canCopy) return;
        try {
            await navigator.clipboard.writeText(this.msg);
            this.copyState = 'copied';
        } catch (e) {
            // Clipboard blocked: select the text so it can be copied by hand.
            const field = this.$refs.draft;
            field?.focus();
            field?.select();
            this.copyState = 'selected';
        }
    },
});
