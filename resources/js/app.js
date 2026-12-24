const EDITOR_OUTPUT_WIDTH = 800;
const EDITOR_OUTPUT_HEIGHT = 860;
const BG_REMOVE_MAX_DIM = 1280;

function createTransparentWhiteRemovedCanvas(img, tolerance) {
    const srcW = img.naturalWidth || img.width || EDITOR_OUTPUT_WIDTH;
    const srcH = img.naturalHeight || img.height || EDITOR_OUTPUT_HEIGHT;
    const scale = Math.min(1, BG_REMOVE_MAX_DIM / Math.max(srcW, srcH));
    const w = Math.max(1, Math.round(srcW * scale));
    const h = Math.max(1, Math.round(srcH * scale));

    const off = document.createElement('canvas');
    off.width = w;
    off.height = h;
    const ctx = off.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(img, 0, 0, w, h);

    const imageData = ctx.getImageData(0, 0, w, h);
    const data = imageData.data;
    const total = w * h;
    const visited = new Uint8Array(total);
    const removed = new Uint8Array(total);
    const queue = new Int32Array(total);
    let head = 0;
    let tail = 0;

    // Tolerance controls how close to white/light-neutral a border pixel can be
    const minChannel = Math.max(150, 255 - tolerance * 1.45);
    const maxSpread = Math.min(60, 14 + tolerance * 0.75);
    const maxDistSq = Math.pow(tolerance * 2.1, 2);

    const isBackgroundPixel = (idx) => {
        const o = idx * 4;
        const a = data[o + 3];
        if (a < 20) return true;
        const r = data[o];
        const g = data[o + 1];
        const b = data[o + 2];
        const minC = Math.min(r, g, b);
        const maxC = Math.max(r, g, b);
        if (minC < minChannel || (maxC - minC) > maxSpread) {
            return false;
        }
        const dr = 255 - r;
        const dg = 255 - g;
        const db = 255 - b;
        return (dr * dr + dg * dg + db * db) <= maxDistSq;
    };

    const enqueueIfBg = (x, y) => {
        const idx = y * w + x;
        if (visited[idx]) return;
        visited[idx] = 1;
        if (isBackgroundPixel(idx)) {
            removed[idx] = 1;
            queue[tail++] = idx;
        }
    };

    // Seed flood-fill from all 4 outer borders so inner white details (e.g., guitar pickguards) stay intact
    for (let x = 0; x < w; x++) {
        enqueueIfBg(x, 0);
        enqueueIfBg(x, h - 1);
    }
    for (let y = 1; y < h - 1; y++) {
        enqueueIfBg(0, y);
        enqueueIfBg(w - 1, y);
    }

    while (head < tail) {
        const idx = queue[head++];
        const x = idx % w;
        const y = (idx - x) / w;

        if (x > 0) enqueueIfBg(x - 1, y);
        if (x + 1 < w) enqueueIfBg(x + 1, y);
        if (y > 0) enqueueIfBg(x, y - 1);
        if (y + 1 < h) enqueueIfBg(x, y + 1);
    }

    // Clear removed pixels and softly feather 1px edge to prevent harsh white halos on dark studio backgrounds
    for (let i = 0; i < total; i++) {
        const o = i * 4;
        if (removed[i]) {
            data[o + 3] = 0;
            continue;
        }

        const x = i % w;
        const y = (i - x) / w;
        let bgNeighbors = 0;
        if (x > 0 && removed[i - 1]) bgNeighbors++;
        if (x + 1 < w && removed[i + 1]) bgNeighbors++;
        if (y > 0 && removed[i - w]) bgNeighbors++;
        if (y + 1 < h && removed[i + w]) bgNeighbors++;

        if (bgNeighbors > 0) {
            const r = data[o];
            const g = data[o + 1];
            const b = data[o + 2];
            const brightness = (r + g + b) / 3;
            if (brightness > 195) {
                const factor = Math.max(0.18, 1 - (bgNeighbors * 0.22));
                data[o + 3] = Math.round(data[o + 3] * factor);
            }
        }
    }

    ctx.putImageData(imageData, 0, 0);
    return off;
}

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

        // Transform & appearance state
        zoom: 1,
        offsetX: 0,
        offsetY: 0,
        rotation: 0,
        fineAngle: 0,
        flipH: false,
        brightness: 100,
        contrast: 100,
        bgMode: 'studio', // studio | dark | white | transparent
        removeWhiteBg: false,
        whiteTolerance: 28,
        showGrid: true,

        // Internal non-reactive-heavy state
        _img: null,
        _processedSource: null,
        _processedTolerance: null,
        _dragging: false,
        _dragStartX: 0,
        _dragStartY: 0,
        _dragOriginX: 0,
        _dragOriginY: 0,
        _objectUrls: [],

        init() {
            this.$watch('zoom', () => this.renderCanvas());
            this.$watch('fineAngle', () => this.renderCanvas());
            this.$watch('brightness', () => this.renderCanvas());
            this.$watch('contrast', () => this.renderCanvas());
            this.$watch('bgMode', () => this.renderCanvas());
            this.$watch('showGrid', () => this.renderCanvas());
            this.$watch('removeWhiteBg', () => {
                this._processedSource = null;
                this.renderCanvas();
            });
            this.$watch('whiteTolerance', () => {
                if (this.removeWhiteBg) {
                    this._processedSource = null;
                    this.renderCanvas();
                }
            });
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
                this._processedSource = null;
                this._processedTolerance = null;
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

        resetAdjustments(shouldRender = true) {
            this.zoom = 1;
            this.offsetX = 0;
            this.offsetY = 0;
            this.rotation = 0;
            this.fineAngle = 0;
            this.flipH = false;
            this.brightness = 100;
            this.contrast = 100;
            this.bgMode = 'studio';
            this.removeWhiteBg = false;
            this.whiteTolerance = 28;
            this._processedSource = null;
            if (shouldRender) {
                this.renderCanvas();
            }
        },

        getBaseScale(mode = 'cover') {
            if (!this._img) return 1;
            const imgW = this._img.naturalWidth || this._img.width || EDITOR_OUTPUT_WIDTH;
            const imgH = this._img.naturalHeight || this._img.height || EDITOR_OUTPUT_HEIGHT;
            const quarterTurn = Math.abs(this.rotation % 180) === 90;
            const effW = quarterTurn ? imgH : imgW;
            const effH = quarterTurn ? imgW : imgH;

            if (mode === 'contain') {
                return Math.min((EDITOR_OUTPUT_WIDTH * 0.88) / effW, (EDITOR_OUTPUT_HEIGHT * 0.88) / effH);
            }
            return Math.max(EDITOR_OUTPUT_WIDTH / effW, EDITOR_OUTPUT_HEIGHT / effH);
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
            this.renderCanvas();
        },

        toggleFlipH() {
            this.flipH = !this.flipH;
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
            const scaleX = EDITOR_OUTPUT_WIDTH / Math.max(1, rect.width);
            const scaleY = EDITOR_OUTPUT_HEIGHT / Math.max(1, rect.height);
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

        getDrawableSource() {
            if (!this._img) return null;
            if (!this.removeWhiteBg) return this._img;

            if (!this._processedSource || this._processedTolerance !== Number(this.whiteTolerance)) {
                this._processedSource = createTransparentWhiteRemovedCanvas(this._img, Number(this.whiteTolerance));
                this._processedTolerance = Number(this.whiteTolerance);
            }
            return this._processedSource;
        },

        drawToContext(ctx, width, height, withOverlay = false) {
            ctx.clearRect(0, 0, width, height);

            // Backdrop fill
            if (this.bgMode === 'studio') {
                ctx.fillStyle = '#121215';
                ctx.fillRect(0, 0, width, height);
                const grad = ctx.createRadialGradient(
                    width * 0.5,
                    height * 0.42,
                    width * 0.05,
                    width * 0.5,
                    height * 0.48,
                    width * 0.72
                );
                grad.addColorStop(0, 'rgba(201, 160, 92, 0.14)');
                grad.addColorStop(0.65, 'rgba(18, 18, 21, 0.65)');
                grad.addColorStop(1, 'rgba(11, 11, 13, 0.96)');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, width, height);
            } else if (this.bgMode === 'dark') {
                ctx.fillStyle = '#0B0B0D';
                ctx.fillRect(0, 0, width, height);
            } else if (this.bgMode === 'white') {
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, width, height);
            } else if (withOverlay) {
                // Checkerboard preview for transparent mode (not exported)
                const tile = 24;
                for (let y = 0; y < height; y += tile) {
                    for (let x = 0; x < width; x += tile) {
                        ctx.fillStyle = ((x / tile + y / tile) % 2 === 0) ? '#26262a' : '#1a1a1d';
                        ctx.fillRect(x, y, tile, tile);
                    }
                }
            }

            const source = this.getDrawableSource();
            if (!source) return;

            const srcW = source.naturalWidth || source.width || width;
            const srcH = source.naturalHeight || source.height || height;
            const baseScale = this.getBaseScale('cover');
            const imgW = this._img.naturalWidth || this._img.width || width;
            const sourceScaleCorrection = imgW / srcW;
            const finalScale = baseScale * Number(this.zoom) * sourceScaleCorrection;
            const totalRad = ((Number(this.rotation) + Number(this.fineAngle)) * Math.PI) / 180;

            ctx.save();
            ctx.filter = `brightness(${this.brightness}%) contrast(${this.contrast}%)`;
            ctx.translate(width / 2 + this.offsetX, height / 2 + this.offsetY);
            ctx.rotate(totalRad);
            ctx.scale(this.flipH ? -finalScale : finalScale, finalScale);
            ctx.drawImage(source, -srcW / 2, -srcH / 2, srcW, srcH);
            ctx.restore();

            if (withOverlay && this.showGrid) {
                ctx.save();
                ctx.strokeStyle = 'rgba(223, 186, 120, 0.28)';
                ctx.lineWidth = 1.5;
                for (let i = 1; i <= 2; i++) {
                    const gx = (width / 3) * i;
                    const gy = (height / 3) * i;
                    ctx.beginPath();
                    ctx.moveTo(gx, 0);
                    ctx.lineTo(gx, height);
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.moveTo(0, gy);
                    ctx.lineTo(width, gy);
                    ctx.stroke();
                }
                ctx.restore();
            }
        },

        renderCanvas() {
            const canvas = this.$refs.editorCanvas;
            if (!canvas) return;
            if (canvas.width !== EDITOR_OUTPUT_WIDTH || canvas.height !== EDITOR_OUTPUT_HEIGHT) {
                canvas.width = EDITOR_OUTPUT_WIDTH;
                canvas.height = EDITOR_OUTPUT_HEIGHT;
            }
            const ctx = canvas.getContext('2d');
            this.drawToContext(ctx, EDITOR_OUTPUT_WIDTH, EDITOR_OUTPUT_HEIGHT, true);
        },

        applyEdit() {
            if (!this._img || this.saving) return;
            this.saving = true;
            this.errorMessage = '';

            const outCanvas = document.createElement('canvas');
            outCanvas.width = EDITOR_OUTPUT_WIDTH;
            outCanvas.height = EDITOR_OUTPUT_HEIGHT;
            const ctx = outCanvas.getContext('2d');
            this.drawToContext(ctx, EDITOR_OUTPUT_WIDTH, EDITOR_OUTPUT_HEIGHT, false);

            const isTransparent = this.bgMode === 'transparent';
            const mimeType = isTransparent ? 'image/png' : 'image/webp';
            const ext = isTransparent ? 'png' : 'webp';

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
                    if (blob && (blob.type === mimeType || isTransparent)) {
                        finishWithBlob(blob, blob.type || mimeType, ext);
                        return;
                    }
                    // Fallback to JPEG if browser cannot encode WebP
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
