{{-- One shared modal for every popup (story, WhatsApp draft, photos, video, journal). --}}
<dialog id="popup" class="dlg" x-ref="popup" aria-labelledby="popup-title"
        :class="{ 'is-media': dlg && (dlg.kind === 'photo' || dlg.kind === 'video'), 'is-pdf': dlg && dlg.kind === 'journal' && journalItem.pdf }"
        @close="afterClose()"
        @click="if ($event.target === $refs.popup) closeDialog()"
        @keydown.arrow-left="dlg && dlg.kind === 'photo' && step(-1)"
        @keydown.arrow-right="dlg && dlg.kind === 'photo' && step(1)">
    <div class="dlg-body" @touchstart.passive="swipeStart($event)" @touchend.passive="swipeEnd($event)">
        <button type="button" class="dlg-close" @click="closeDialog()" :aria-label="t(ui.close)">
            <x-asset-icon name="icons/close" />
        </button>

        {{-- Branch story --}}
        <template x-if="dlg && dlg.kind === 'story'">
            <div class="dlg-story">
                <img :src="story.image" :alt="t(story.image_alt)" width="1254" height="1254">
                <p class="label" x-text="t(story.label)"></p>
                <h2 id="popup-title" x-text="t(story.title)"></h2>
                <template x-for="para in story.paragraphs" :key="para.en">
                    <p x-text="t(para)"></p>
                </template>
                <button type="button" class="btn btn-green" @click="openWa('session', $event, true)">
                    <x-asset-icon name="icons/wa" />
                    <span x-text="t(topics.session.title)"></span>
                </button>
            </div>
        </template>

        {{-- WhatsApp draft --}}
        <template x-if="dlg && dlg.kind === 'wa'">
            <div class="dlg-wa">
                <p class="label" x-text="place"></p>
                <h2 id="popup-title" x-text="t(topics[dlg.topic].title)"></h2>
                <p class="wa-to"><span x-text="t(ui.to)"></span>: <bdi x-text="phoneDisplay"></bdi></p>
                <label for="wa-message" x-text="t(ui.message)"></label>
                <textarea id="wa-message" x-ref="draft" rows="5" :maxlength="maxLength" x-model="msg"
                          @input="msgEdited = true; copyState = ''"></textarea>
                <p class="wa-hint" x-text="t(ui.hint)"></p>
                <p class="wa-count" aria-hidden="true" x-text="msg.length + ' / ' + maxLength"></p>
                <template x-if="!verified">
                    <p class="wa-preview" x-text="t(ui.previewOnly)"></p>
                </template>
                <div class="wa-actions">
                    <a class="btn btn-green" target="_blank" rel="noopener"
                       :href="canOpen ? waHref : null" :aria-disabled="!canOpen">
                        <x-asset-icon name="icons/wa" />
                        <span x-text="t(ui.open)"></span>
                    </a>
                    <button type="button" class="btn btn-line-dark" :disabled="!canCopy" @click="copyDraft()">
                        <x-asset-icon name="icons/copyfile" />
                        <span x-text="copyState === 'copied' ? t(ui.copied) : copyState === 'selected' ? t(ui.selected) : t(ui.copy)"></span>
                    </button>
                </div>
            </div>
        </template>

        {{-- Journal entry: the PDF when there is one, otherwise the sample layout --}}
        <template x-if="dlg && dlg.kind === 'journal' && journalItem.pdf">
            <div class="dlg-pdf">
                <h2 id="popup-title" x-text="t(journalItem.title)"></h2>
                <p class="journal-meta" x-text="t(journalItem.meta)"></p>
                <iframe class="pdf-frame" :src="journalItem.pdf.src + '#view=FitH'" :title="t(journalItem.title)" loading="lazy"></iframe>
                <p class="pdf-hint" x-text="t(ui.pdfFallback)"></p>
                <div class="pdf-actions">
                    <a class="btn btn-green" :href="journalItem.pdf.src" :download="journalItem.pdf.name">
                        <x-asset-icon name="icons/down" />
                        <span x-text="t(ui.download) + (journalItem.pdf.size ? ' (' + (journalItem.pdf.size / 1048576 >= 1 ? (journalItem.pdf.size / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(journalItem.pdf.size / 1024)) + ' KB') + ')' : '')"></span>
                    </a>
                    <a class="btn btn-line" :href="journalItem.pdf.src" target="_blank" rel="noopener">
                        <span x-text="t(ui.openTab)"></span>
                    </a>
                </div>
            </div>
        </template>
        <template x-if="dlg && dlg.kind === 'journal' && !journalItem.pdf">
            <div class="dlg-journal">
                <p class="label" x-text="t(ui.sampleEntry)"></p>
                <h2 id="popup-title" x-text="t(journalItem.title)"></h2>
                <p class="journal-warning" x-text="t(ui.journalWarning)"></p>
                <dl>
                    <template x-for="field in ui.journalFields" :key="field.en">
                        <div>
                            <dt x-text="t(field)"></dt>
                            <dd x-text="t(ui.notAdded)"></dd>
                        </div>
                    </template>
                </dl>
            </div>
        </template>

        {{-- Photo viewer --}}
        <template x-if="dlg && dlg.kind === 'photo'">
            <div class="dlg-photo">
                <img :src="photo.src" :alt="t(photo.alt)" width="762" height="506">
                <div class="viewer-bar">
                    <button type="button" class="viewer-nav" x-show="photos.length > 1" @click="step(-1)" :aria-label="t(ui.prev)">
                        <x-asset-icon name="icons/down" />
                    </button>
                    <div class="viewer-title" aria-live="polite" aria-atomic="true">
                        <strong id="popup-title" x-text="t(photo.title)"></strong>
                        <span x-show="photos.length > 1" x-text="(photoIndex + 1) + ' ' + t(ui.photoOf) + ' ' + photos.length"></span>
                    </div>
                    <button type="button" class="viewer-nav" x-show="photos.length > 1" @click="step(1)" :aria-label="t(ui.next)">
                        <x-asset-icon name="icons/down" />
                    </button>
                </div>
            </div>
        </template>

        {{-- Video player --}}
        <template x-if="dlg && dlg.kind === 'video'">
            <div class="dlg-video">
                <div class="video-bar">
                    <h2 id="popup-title" x-text="t(video.title)"></h2>
                </div>
                <video x-ref="player" controls playsinline preload="metadata" :poster="video.poster" :src="video.src"
                       :aria-label="t(video.title)"></video>
                <p class="video-note" x-text="t(video.note)"></p>
            </div>
        </template>
    </div>
</dialog>
