const EDITOR_PRESETS = {
    catalog: { width: 800, height: 1000, label: 'Katalog (4:5)' },
    square: { width: 860, height: 860, label: 'Persegi (1:1)' },
};

window.productImageEditor = function productImageEditor(config = {}) {
    return {
        preview: config.initialUrl || null,
        originalUrl: config.initialUrl || null,
        sourceName: 'produk',
        editorOpen: false,
        loading: false,
        saving: false,
        edited: false,
        errorMessage: '',

        // Transform state
        aspectMode: 'catalog', // catalog (4:5) | square (1:1) | auto
        canvasWidth: EDITOR_PRESETS.catalog.width,
        canvasHeight: EDITOR_PRESETS.catalog.height,
        zoom: 1,
        offsetX: 0,
        offsetY: 0,
        rotation: 0,

        // Internal state
        _img: null,
        _dragging: false,
        _dragStartX: 0,
        _dragStartY: 0,
        _dragOriginX: 0,
        _dragOriginY: 0,
        _objectUrls: [],

        init() {
            this.$watch('zoom', () => this.renderCanvas());
        },

        onFileSelected(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            this.sourceName = file.name.replace(/\.[^/.]+$/, '') || 'produk';
            const blobUrl = URL.createObjectURL(file);
            this._objectUrls.push(blobUrl);
            this.preview = blobUrl;
            this.originalUrl = blobUrl;
            this.edited = false;
            this.openEditor(blobUrl);
        },

        openEditor(urlOverride = null) {
            const targetUrl = urlOverride || this.preview || this.originalUrl;
            if (!targetUrl) return;

            this.errorMessage = '';
            this.loading = true;
            this.editorOpen = true;

            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                this._img = img;
                this.resetAdjustments(false);
                this.loading = false;
                this.$nextTick(() => this.renderCanvas());
            };
            img.onerror = () => {
                this.loading = false;
                this.errorMessage = 'Foto tidak bisa dimuat ke editor. Coba pilih ulang file gambar.';
            };
            img.src = targetUrl;
        },

        closeEditor() {
            this.editorOpen = false;
            this._dragging = false;
        },

        get canvasAspectStyle() {
            return `aspect-ratio: ${this.canvasWidth} / ${this.canvasHeight};`;
        },

        setAspectMode(mode, shouldRender = true) {
            this.aspectMode = mode;
            if (mode === 'auto' && this._img) {
                const imgW = this._img.naturalWidth || this._img.width || EDITOR_PRESETS.catalog.width;
                const imgH = this._img.naturalHeight || this._img.height || EDITOR_PRESETS.catalog.height;
                const quarterTurn = Math.abs(this.rotation % 180) === 90;
                const effW = quarterTurn ? imgH : imgW;
                const effH = quarterTurn ? imgW : imgH;
                const scale = 1200 / Math.max(effW, effH);
                this.canvasWidth = Math.max(360, Math.round(effW * scale));
                this.canvasHeight = Math.max(360, Math.round(effH * scale));
            } else {
                const preset = EDITOR_PRESETS[mode] || EDITOR_PRESETS.catalog;
                this.canvasWidth = preset.width;
                this.canvasHeight = preset.height;
            }
            this.offsetX = 0;
            this.offsetY = 0;
            this.zoom = 1;
            if (shouldRender) {
                this.$nextTick(() => this.renderCanvas());
            }
        },

        resetAdjustments(shouldRender = true) {
            this.setAspectMode('catalog', false);
            this.zoom = 1;
            this.offsetX = 0;
            this.offsetY = 0;
            this.rotation = 0;
            if (shouldRender) {
                this.$nextTick(() => this.renderCanvas());
            }
        },

        getBaseScale(mode = 'cover') {
            if (!this._img) return 1;
            const imgW = this._img.naturalWidth || this._img.width || this.canvasWidth;
            const imgH = this._img.naturalHeight || this._img.height || this.canvasHeight;
            const quarterTurn = Math.abs(this.rotation % 180) === 90;
            const effW = quarterTurn ? imgH : imgW;
            const effH = quarterTurn ? imgW : imgH;

            if (mode === 'contain') {
                return Math.min((this.canvasWidth * 0.92) / effW, (this.canvasHeight * 0.92) / effH);
            }
            return Math.max(this.canvasWidth / effW, this.canvasHeight / effH);
        },

        fitContain() {
            const coverScale = this.getBaseScale('cover');
            const containScale = this.getBaseScale('contain');
            this.zoom = Number(Math.max(0.4, Math.min(2.6, containScale / coverScale)).toFixed(2));
            this.offsetX = 0;
            this.offsetY = 0;
            this.renderCanvas();
        },

        fitCover() {
            this.zoom = 1;
            this.offsetX = 0;
            this.offsetY = 0;
            this.renderCanvas();
        },

        rotateBy(deg) {
            this.rotation = (this.rotation + deg + 360) % 360;
            if (this.aspectMode === 'auto') {
                this.setAspectMode('auto', false);
            }
            this.renderCanvas();
        },

        onPointerDown(event) {
            if (!this._img) return;
            this._dragging = true;
            this._dragStartX = event.clientX;
            this._dragStartY = event.clientY;
            this._dragOriginX = this.offsetX;
            this._dragOriginY = this.offsetY;
            if (event.currentTarget && event.currentTarget.setPointerCapture) {
                event.currentTarget.setPointerCapture(event.pointerId);
            }
        },

        onPointerMove(event) {
            if (!this._dragging) return;
            const canvas = this.$refs.editorCanvas;
            if (!canvas) return;
            const rect = canvas.getBoundingClientRect();
            const scaleX = this.canvasWidth / Math.max(1, rect.width);
            const scaleY = this.canvasHeight / Math.max(1, rect.height);
            this.offsetX = this._dragOriginX + (event.clientX - this._dragStartX) * scaleX;
            this.offsetY = this._dragOriginY + (event.clientY - this._dragStartY) * scaleY;
            this.renderCanvas();
        },

        onPointerUp(event) {
            this._dragging = false;
            if (event.currentTarget && event.currentTarget.releasePointerCapture) {
                try {
                    event.currentTarget.releasePointerCapture(event.pointerId);
                } catch (_) {
                    // Ignore if pointer already released
                }
            }
        },

        onWheelZoom(event) {
            event.preventDefault();
            const delta = event.deltaY < 0 ? 0.08 : -0.08;
            this.zoom = Number(Math.max(0.4, Math.min(2.6, Number(this.zoom) + delta)).toFixed(2));
        },

        drawToContext(ctx, width, height) {
            ctx.clearRect(0, 0, width, height);
            ctx.fillStyle = '#0B0B0D';
            ctx.fillRect(0, 0, width, height);

            if (!this._img) return;

            const srcW = this._img.naturalWidth || this._img.width || width;
            const srcH = this._img.naturalHeight || this._img.height || height;
            const finalScale = this.getBaseScale('cover') * Number(this.zoom);
            const rad = (Number(this.rotation) * Math.PI) / 180;

            ctx.save();
            ctx.translate(width / 2 + this.offsetX, height / 2 + this.offsetY);
            ctx.rotate(rad);
            ctx.scale(finalScale, finalScale);
            ctx.drawImage(this._img, -srcW / 2, -srcH / 2, srcW, srcH);
            ctx.restore();
        },

        renderCanvas() {
            const canvas = this.$refs.editorCanvas;
            if (!canvas) return;
            if (canvas.width !== this.canvasWidth || canvas.height !== this.canvasHeight) {
                canvas.width = this.canvasWidth;
                canvas.height = this.canvasHeight;
            }
            const ctx = canvas.getContext('2d');
            this.drawToContext(ctx, this.canvasWidth, this.canvasHeight);
        },

        applyEdit() {
            if (!this._img || this.saving) return;
            this.saving = true;
            this.errorMessage = '';

            const outCanvas = document.createElement('canvas');
            outCanvas.width = this.canvasWidth;
            outCanvas.height = this.canvasHeight;
            const ctx = outCanvas.getContext('2d');
            this.drawToContext(ctx, this.canvasWidth, this.canvasHeight);

            const mimeType = 'image/webp';
            const ext = 'webp';

            const finishWithBlob = (blob, actualMime, actualExt) => {
                if (!blob) {
                    this.saving = false;
                    this.errorMessage = 'Gagal memproses gambar. Coba lagi.';
                    return;
                }

                const safeBase = (this.sourceName || 'produk')
                    .toLowerCase()
                    .replace(/[^a-z0-9-_]+/g, '-')
                    .replace(/^-+|-+$/g, '') || 'produk';

                const editedFile = new File([blob], `${safeBase}-edited.${actualExt}`, {
                    type: actualMime,
                    lastModified: Date.now(),
                });

                const dt = new DataTransfer();
                dt.items.add(editedFile);
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.files = dt.files;
                }

                const newPreviewUrl = URL.createObjectURL(blob);
                this._objectUrls.push(newPreviewUrl);
                this.preview = newPreviewUrl;
                this.edited = true;
                this.saving = false;
                this.closeEditor();
            };

            outCanvas.toBlob(
                (blob) => {
                    if (blob && blob.type === mimeType) {
                        finishWithBlob(blob, blob.type, ext);
                        return;
                    }
                    outCanvas.toBlob(
                        (jpgBlob) => finishWithBlob(jpgBlob, 'image/jpeg', 'jpg'),
                        'image/jpeg',
                        0.92
                    );
                },
                mimeType,
                0.92
            );
        },
    };
};

window.productGalleryUploader = function productGalleryUploader(config = {}) {
    return {
        maxExtra: Number(config.maxExtra || 4),
        existing: Array.isArray(config.existing)
            ? config.existing.map((item) => ({
                  path: item.path,
                  url: item.url,
                  removed: false,
              }))
            : [],
        queued: [], // [{ id, file, url, name }]
        limitNotice: '',

        get activeExistingCount() {
            return this.existing.filter((item) => !item.removed).length;
        },

        get totalExtraCount() {
            return this.activeExistingCount + this.queued.length;
        },

        get remainingSlots() {
            return Math.max(0, this.maxExtra - this.totalExtraCount);
        },

        syncInputFiles() {
            if (!this.$refs.galleryInput) return;
            const dt = new DataTransfer();
            this.queued.forEach((entry) => dt.items.add(entry.file));
            this.$refs.galleryInput.files = dt.files;
        },

        onFilesAdded(event) {
            const incoming = Array.from(event.target.files || []);
            if (incoming.length === 0) return;

            this.limitNotice = '';
            let skipped = 0;

            for (const file of incoming) {
                if (this.remainingSlots <= 0) {
                    skipped++;
                    continue;
                }
                const url = URL.createObjectURL(file);
                this.queued.push({
                    id: `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
                    file,
                    url,
                    name: file.name,
                });
            }

            if (skipped > 0) {
                this.limitNotice = `Maksimal ${this.maxExtra} foto tambahan (total 5 foto per produk). ${skipped} foto tidak ditambahkan.`;
            }

            this.syncInputFiles();
        },

        removeQueued(index) {
            const item = this.queued[index];
            if (item && item.url) {
                URL.revokeObjectURL(item.url);
            }
            this.queued.splice(index, 1);
            this.limitNotice = '';
            this.syncInputFiles();
        },

        toggleRemoveExisting(index) {
            const item = this.existing[index];
            if (!item) return;

            if (item.removed && this.remainingSlots <= 0) {
                this.limitNotice = `Hapus salah satu foto lain terlebih dahulu (maksimal ${this.maxExtra} foto tambahan).`;
                return;
            }

            item.removed = !item.removed;
            this.limitNotice = '';
        },
    };
};
