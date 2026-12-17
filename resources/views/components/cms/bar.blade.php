@props(['cms'])
<script>window.__CMS__ = @json($cms);</script>

{{-- Top bar --}}
<div class="cms-ui cms-bar" role="region" aria-label="Alat edit halaman">
    <div class="cms-bar-group">
        <strong class="cms-brand">Edit</strong>
        <span class="cms-chip" :class="$store.cms.dirty ? 'is-dirty' : 'is-clean'"
              x-text="$store.cms.dirty ? 'Ada perubahan belum terbit' : 'Sama dengan versi terbit v' + $store.cms.version"></span>
        <span class="cms-save" aria-live="polite" x-text="$store.cms.status"></span>
    </div>

    <div class="cms-bar-group">
        <span class="cms-bar-label">Bahasa:</span>
        <div class="cms-seg" role="group" aria-label="Bahasa yang diedit">
            <button type="button" :aria-pressed="lang === 'en'" @click="setLang('en')">EN</button>
            <button type="button" :aria-pressed="lang === 'id'" @click="setLang('id')">ID</button>
        </div>
    </div>

    <div class="cms-bar-group cms-bar-actions">
        <button type="button" @click="$store.cms.openPhotos()">Foto &amp; video</button>
        <a :href="$store.cms.urls.preview" target="_blank" rel="noopener">Pratinjau</a>
        <a :href="$store.cms.urls.history">Riwayat</a>
        <a :href="$store.cms.urls.settings">Pengaturan</a>
        <template x-if="$store.cms.canPublish">
            <button type="button" @click="$store.cms.toggleMaintenance()"
                    :class="$store.cms.maintenance ? 'is-warn' : ''"
                    x-text="$store.cms.maintenance ? 'Pemeliharaan AKTIF · matikan' : 'Pemeliharaan'"></button>
        </template>
        <template x-if="$store.cms.canPublish && $store.cms.dirty">
            <button type="button" class="is-danger" @click="$store.cms.discard()">Buang draf</button>
        </template>
        <button type="button" class="is-primary" @click="$store.cms.openPublish()"
                :disabled="!$store.cms.canPublish"
                :title="$store.cms.canPublish ? '' : 'Hanya admin yang dapat menerbitkan'">Terbitkan</button>
        <a :href="$store.cms.urls.admin">Admin</a>
    </div>
</div>

<div class="cms-ui cms-toast" role="status" x-show="$store.cms.toast" x-cloak x-transition
     :class="$store.cms.toast && $store.cms.toast.type === 'error' ? 'is-error' : ''">
    <span x-text="$store.cms.toast && $store.cms.toast.text"></span>
    <template x-if="$store.cms.toast && $store.cms.toast.reload">
        <button type="button" @click="location.reload()">Muat ulang</button>
    </template>
</div>

{{-- Side panel --}}
<div class="cms-ui cms-scrim" x-show="$store.cms.panel" x-cloak @click="$store.cms.closePanel()"></div>
<aside class="cms-ui cms-panel" x-show="$store.cms.panel" x-cloak x-transition.opacity.duration.150ms
       @keydown.escape.window="$store.cms.closePanel()" aria-live="polite">
    <header class="cms-panel-head">
        <h2 x-text="$store.cms.panelTitle"></h2>
        <button type="button" @click="$store.cms.closePanel()">Tutup</button>
    </header>

    <div class="cms-panel-body">
        {{-- Change one image (alt text + replace) --}}
        <template x-if="$store.cms.panel === 'image'">
            <div>
                <img class="cms-thumb-lg" :src="$store.cms.image.src" alt="">
                <button type="button" class="cms-btn is-primary" @click="$store.cms.pickFor('image', $store.cms.image.path)">Ganti gambar dari pustaka</button>
                <h3>Teks alternatif (untuk pembaca layar)</h3>
                <label>Inggris
                    <textarea rows="2" x-model="$store.cms.image.alt.en" @change="$store.cms.saveText($store.cms.image.path + '.alt.en', $store.cms.image.alt.en)"></textarea>
                </label>
                <label>Indonesia
                    <textarea rows="2" x-model="$store.cms.image.alt.id" @change="$store.cms.saveText($store.cms.image.path + '.alt.id', $store.cms.image.alt.id)"></textarea>
                </label>
                <p class="cms-help">Jelaskan isi gambar secara singkat. Perubahan teks tersimpan otomatis ke draf.</p>
            </div>
        </template>

        {{-- Media library --}}
        <template x-if="$store.cms.panel === 'picker'">
            <div>
                <label class="cms-upload">
                    <input type="file" :accept="$store.cms.pickKind === 'video' ? 'video/mp4' : $store.cms.pickKind === 'pdf' ? 'application/pdf' : 'image/jpeg,image/png,image/webp'"
                           @change="$store.cms.upload($event)">
                    <span x-text="$store.cms.uploading ? 'Mengunggah…' : 'Unggah berkas baru'"></span>
                </label>
                <p class="cms-help" x-text="$store.cms.pickKind === 'video' ? 'MP4, maksimal 60 MB.' : $store.cms.pickKind === 'pdf' ? 'PDF, maksimal 25 MB.' : 'JPG, PNG, atau WebP, maksimal 10 MB. Foto diubah ke WebP otomatis.'"></p>
                <div class="cms-media-grid">
                    <template x-for="m in $store.cms.pickable" :key="m.id">
                        <button type="button" class="cms-media" @click="$store.cms.choose(m)">
                            <template x-if="m.kind === 'image'"><img :src="m.src" alt="" loading="lazy"></template>
                            <template x-if="m.kind === 'video'"><video :src="m.src" preload="metadata" muted></video></template>
                            <template x-if="m.kind === 'pdf'"><b class="cms-pdf-tile">PDF</b></template>
                            <span x-text="m.name || m.src.split('/').pop()"></span>
                        </button>
                    </template>
                </div>
                <p class="cms-help" x-show="!$store.cms.pickable.length">Belum ada berkas. Unggah yang pertama di atas.</p>
            </div>
        </template>

        {{-- New price card --}}
        <template x-if="$store.cms.panel === 'newcard'">
            <form @submit.prevent="$store.cms.saveCard()">
                <label><span>Judul kartu <i class="cms-req">wajib</i></span>
                    <input type="text" maxlength="80" x-model="$store.cms.card.name_id" placeholder="Mis. Terapi Balur" autofocus>
                </label>
                <label><span>Judul dalam bahasa Inggris <i class="cms-opt">boleh dikosongkan</i></span>
                    <input type="text" maxlength="80" x-model="$store.cms.card.name_en" placeholder="Mis. Balur therapy">
                </label>

                <label class="cms-check"><input type="checkbox" x-model="$store.cms.card.ask"> Tanyakan tarif (tanpa angka)</label>
                <label x-show="!$store.cms.card.ask">Harga
                    <span class="cms-money"><b>Rp</b>
                        <input type="text" inputmode="numeric" autocomplete="off" placeholder="350.000"
                               :value="$store.cms.card.priceText"
                               @input="$store.cms.typePrice($store.cms.card, $event.target.value); $event.target.value = $store.cms.card.priceText">
                    </span>
                </label>
                <p class="cms-help" x-show="!$store.cms.card.ask && $store.cms.card.price">
                    Tampil: <strong x-text="'Rp' + Number($store.cms.card.price).toLocaleString('en-US')"></strong> (EN)
                    · <strong x-text="'Rp' + Number($store.cms.card.price).toLocaleString('id-ID')"></strong> (ID)
                </p>

                <label x-show="!$store.cms.card.ask">Satuan
                    <input type="text" list="cms-units" maxlength="30" x-model="$store.cms.card.unit">
                    <datalist id="cms-units"><template x-for="u in $store.cms.units" :key="u[0]"><option :value="u[0]"></option></template></datalist>
                </label>

                <label><span>Deskripsi singkat <i class="cms-opt">opsional</i></span>
                    <textarea rows="2" maxlength="300" x-model="$store.cms.card.desc_id" placeholder="Apa yang termasuk di layanan ini"></textarea>
                </label>

                <details class="cms-more">
                    <summary>Pengaturan lain</summary>
                    <label>Deskripsi dalam bahasa Inggris
                        <textarea rows="2" maxlength="300" x-model="$store.cms.card.desc_en"></textarea>
                    </label>
                    <label>Ikon
                        <select x-model="$store.cms.card.icon">
                            <template x-for="o in $store.cms.icons" :key="o[0]"><option :value="o[0]" x-text="o[1]"></option></template>
                        </select>
                    </label>
                    <label>Tombol membuka pesan tentang
                        <select x-model="$store.cms.card.topic">
                            <template x-for="o in $store.cms.topics" :key="o[0]"><option :value="o[0]" x-text="o[1]"></option></template>
                        </select>
                    </label>
                </details>

                <p class="cms-help">Bahasa yang dikosongkan memakai teks bahasa lainnya. Kartu muncul di draf dan baru tampil untuk pengunjung setelah diterbitkan. Teksnya bisa diubah lagi langsung di kartu.</p>
                <button type="submit" class="cms-btn is-primary" :disabled="$store.cms.cardBusy" x-text="$store.cms.cardBusy ? 'Menambah…' : 'Tambah kartu'"></button>
            </form>
        </template>

        {{-- New journal entry --}}
        <template x-if="$store.cms.panel === 'newjournal'">
            <form @submit.prevent="$store.cms.saveEntry()">
                <label><span>Judul <i class="cms-req">wajib</i></span>
                    <input type="text" maxlength="160" x-model="$store.cms.entry.title_id" placeholder="Mis. Efek terapi balur pada nyeri sendi" autofocus>
                </label>
                <label><span>Judul dalam bahasa Inggris <i class="cms-opt">boleh dikosongkan</i></span>
                    <input type="text" maxlength="160" x-model="$store.cms.entry.title_en">
                </label>
                <label><span>Penulis · Jurnal · Tahun <i class="cms-opt">opsional</i></span>
                    <input type="text" maxlength="200" x-model="$store.cms.entry.meta" placeholder="Mis. Sari, A. · Jurnal Kesehatan · 2024">
                </label>
                <label class="cms-file"><span>Berkas PDF <i class="cms-opt">opsional, maks. 25 MB</i></span>
                    <input type="file" accept="application/pdf" @change="$store.cms.pickEntryFile($event)">
                </label>
                <p class="cms-help">Dengan PDF, tombol "Pratinjau PDF" membuka dokumennya langsung dan pengunjung bisa mengunduhnya. Tanpa PDF, entri tampil sebagai contoh. PDF juga bisa dipasang nanti lewat tombol Atur di entri.</p>
                <button type="submit" class="cms-btn is-primary" :disabled="$store.cms.entryBusy" x-text="$store.cms.entryBusy ? 'Menambah…' : 'Tambah entri'"></button>
            </form>
        </template>

        {{-- Card / question settings --}}
        <template x-if="$store.cms.panel === 'item'">
            <form @submit.prevent="$store.cms.saveItem()">
                <template x-if="$store.cms.item.collection === 'pricing.services'">
                    <div>
                        <label class="cms-check"><input type="checkbox" x-model="$store.cms.form.ask"> Tanyakan tarif (tanpa angka)</label>
                        <label x-show="!$store.cms.form.ask">Harga
                            <span class="cms-money"><b>Rp</b>
                                <input type="text" inputmode="numeric" autocomplete="off" placeholder="350.000"
                                       :value="$store.cms.form.priceText"
                                       @input="$store.cms.typePrice($store.cms.form, $event.target.value); $event.target.value = $store.cms.form.priceText">
                            </span>
                        </label>
                        <p class="cms-help" x-show="!$store.cms.form.ask && $store.cms.form.price">
                            Tampil: <strong x-text="'Rp' + Number($store.cms.form.price).toLocaleString('en-US')"></strong> (EN)
                            · <strong x-text="'Rp' + Number($store.cms.form.price).toLocaleString('id-ID')"></strong> (ID)
                        </p>
                        <label class="cms-check"><input type="checkbox" x-model="$store.cms.form.sample"> Tandai sebagai "contoh harga"</label>
                        <label>Ikon
                            <select x-model="$store.cms.form.icon">
                                <template x-for="o in $store.cms.icons" :key="o[0]"><option :value="o[0]" x-text="o[1]"></option></template>
                            </select>
                        </label>
                        <label>Tombol membuka pesan tentang
                            <select x-model="$store.cms.form.topic">
                                <template x-for="o in $store.cms.topics" :key="o[0]"><option :value="o[0]" x-text="o[1]"></option></template>
                            </select>
                        </label>
                        <p class="cms-help">Nama, satuan, deskripsi, dan teks tombol diedit langsung di kartu (klik teksnya).</p>
                    </div>
                </template>
                <template x-if="$store.cms.item.collection === 'faq.items'">
                    <div>
                        <label class="cms-check"><input type="checkbox" x-model="$store.cms.form.initial"> Terbuka saat halaman dimuat</label>
                        <label>Tombol di bawah jawaban
                            <select x-model="$store.cms.form.action">
                                <option value="">Tanpa tombol</option>
                                <template x-for="o in $store.cms.topics" :key="o[0]"><option :value="o[0]" x-text="'Buka pesan: ' + o[1]"></option></template>
                            </select>
                        </label>
                    </div>
                </template>
                <template x-if="$store.cms.item.collection === 'research.items'">
                    <div>
                        <template x-if="$store.cms.form.pdf">
                            <div class="cms-pdf-card">
                                <strong x-text="$store.cms.form.pdf.name"></strong>
                                <span x-text="$store.cms.fileSize($store.cms.form.pdf.size)"></span>
                                <a :href="$store.cms.form.pdf.src" target="_blank" rel="noopener">Buka PDF</a>
                            </div>
                        </template>
                        <p class="cms-help" x-show="!$store.cms.form.pdf">Entri ini belum punya PDF, jadi tampil sebagai contoh.</p>
                        <button type="button" class="cms-btn is-primary" @click="$store.cms.pickFor('pdf', 'research.items.@' + $store.cms.item.id)" x-text="$store.cms.form.pdf ? 'Ganti PDF' : 'Pasang PDF'"></button>
                        <button type="button" class="cms-btn" x-show="$store.cms.form.pdf" @click="$store.cms.removePdf()">Lepas PDF</button>
                        <p class="cms-help">Judul dan keterangan penulis diedit langsung di entrinya (klik teksnya).</p>
                    </div>
                </template>
                <button type="submit" class="cms-btn is-primary" x-show="$store.cms.item.collection !== 'research.items'">Simpan pengaturan</button>
            </form>
        </template>

        {{-- Photos and video --}}
        <template x-if="$store.cms.panel === 'photos'">
            <div>
                <p class="cms-help">Foto yang bertanda "Fasilitas" tampil di bagian Fasilitas. Semua foto tampil di penampil galeri. Perubahan diterapkan ke halaman saat panel ditutup.</p>
                <button type="button" class="cms-btn is-primary" @click="$store.cms.pickFor('photo-add', 'photos')">+ Tambah foto</button>

                <ol class="cms-photo-list">
                    <template x-for="(p, i) in $store.cms.photos" :key="p.id">
                        <li :class="p.hidden ? 'is-hidden' : ''">
                            <div class="cms-photo-row">
                                <img :src="p.src" alt="">
                                <div class="cms-photo-fields">
                                    <label>Judul (EN)<input type="text" x-model="p.title.en" @change="$store.cms.savePhoto(p, 'title.en', p.title.en)"></label>
                                    <label>Judul (ID)<input type="text" x-model="p.title.id" @change="$store.cms.savePhoto(p, 'title.id', p.title.id)"></label>
                                    <label>Teks alternatif (EN)<input type="text" x-model="p.alt.en" @change="$store.cms.savePhoto(p, 'alt.en', p.alt.en)"></label>
                                    <label>Teks alternatif (ID)<input type="text" x-model="p.alt.id" @change="$store.cms.savePhoto(p, 'alt.id', p.alt.id)"></label>
                                </div>
                            </div>
                            <div class="cms-photo-actions">
                                <label class="cms-check"><input type="checkbox" :checked="p.facility" @change="$store.cms.savePhoto(p, 'facility', $event.target.checked)"> Fasilitas</label>
                                <button type="button" @click="$store.cms.photoMove(p, -1)" :disabled="i === 0" aria-label="Naik">↑</button>
                                <button type="button" @click="$store.cms.photoMove(p, 1)" :disabled="i === $store.cms.photos.length - 1" aria-label="Turun">↓</button>
                                <button type="button" @click="$store.cms.photoHide(p)" x-text="p.hidden ? 'Tampilkan' : 'Sembunyikan'"></button>
                                <button type="button" @click="$store.cms.pickFor('photo-replace', 'photos.@' + p.id)">Ganti gambar</button>
                                <button type="button" class="is-danger" @click="$store.cms.photoRemove(p)">Hapus</button>
                            </div>
                        </li>
                    </template>
                </ol>

                <h3>Video galeri</h3>
                <label class="cms-check"><input type="checkbox" :checked="$store.cms.video.enabled" @change="$store.cms.videoToggle($event.target.checked)"> Tampilkan video di galeri</label>
                <p class="cms-help" x-text="'Berkas: ' + $store.cms.video.src"></p>
                <div class="cms-photo-actions">
                    <button type="button" @click="$store.cms.pickFor('video', 'gallery.video.src')">Ganti video (MP4)</button>
                    <button type="button" @click="$store.cms.pickFor('poster', 'gallery.video.poster')">Ganti poster</button>
                </div>
                <p class="cms-help">Judul dan keterangan video diedit langsung di galeri.</p>
            </div>
        </template>

        {{-- Publish --}}
        <template x-if="$store.cms.panel === 'publish'">
            <div>
                <p x-show="$store.cms.checking">Memeriksa draf…</p>
                <template x-if="$store.cms.result">
                    <div>
                        <p x-show="!$store.cms.result.dirty" class="cms-callout">Draf sama dengan versi yang sedang terbit. Tidak ada yang perlu diterbitkan.</p>
                        <template x-if="$store.cms.result.errors.length">
                            <div class="cms-callout is-error">
                                <strong>Belum bisa diterbitkan</strong>
                                <ul><template x-for="e in $store.cms.result.errors" :key="e"><li x-text="e"></li></template></ul>
                            </div>
                        </template>
                        <template x-if="$store.cms.result.warnings.length">
                            <div class="cms-callout is-warn">
                                <strong>Periksa dulu</strong>
                                <ul><template x-for="w in $store.cms.result.warnings" :key="w"><li x-text="w"></li></template></ul>
                                <label class="cms-check"><input type="checkbox" x-model="$store.cms.ack"> Saya paham, tetap terbitkan</label>
                            </div>
                        </template>
                        <label>Catatan perubahan (opsional)
                            <input type="text" maxlength="255" x-model="$store.cms.note" placeholder="Mis. harga terapi naik">
                        </label>
                        <button type="button" class="cms-btn is-primary"
                                :disabled="$store.cms.publishing || $store.cms.result.errors.length || !$store.cms.result.dirty || ($store.cms.result.warnings.length && !$store.cms.ack)"
                                @click="$store.cms.publish()"
                                x-text="$store.cms.publishing ? 'Menerbitkan…' : 'Terbitkan sekarang'"></button>
                        <p class="cms-help">Setelah terbit, perubahan langsung tampil di halaman publik. Versi sebelumnya tetap tersimpan di Riwayat dan bisa dipulihkan sebagai draf.</p>
                    </div>
                </template>
            </div>
        </template>
    </div>
</aside>
