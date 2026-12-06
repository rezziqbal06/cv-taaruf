/**
 * Client-side multi-image compression before uploading to Laravel backend.
 * Resizes longest edge to max 1080px, converts to WebP (or JPEG fallback),
 * and iteratively adjusts quality until <= 350 KB per image.
 */

function formatBytes(bytes) {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

function canvasToBlob(canvas, type, quality) {
    return new Promise((resolve) => {
        canvas.toBlob((blob) => resolve(blob), type, quality);
    });
}

async function loadImageSource(file) {
    if ('createImageBitmap' in window) {
        try {
            return await createImageBitmap(file, { imageOrientation: 'from-image' });
        } catch {
            // Fallback to HTMLImageElement
        }
    }

    return new Promise((resolve, reject) => {
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(url);
            resolve(img);
        };
        img.onerror = (err) => {
            URL.revokeObjectURL(url);
            reject(err);
        };
        img.src = url;
    });
}

async function compressImageFile(file, options = {}) {
    const maxDimension = options.maxDimension ?? 1080;
    const maxBytes = options.maxBytes ?? 350 * 1024;
    const minQuality = options.minQuality ?? 0.55;

    const source = await loadImageSource(file);
    const origWidth = source.width;
    const origHeight = source.height;

    const scale = Math.min(1, maxDimension / Math.max(origWidth, origHeight));
    const targetWidth = Math.max(1, Math.round(origWidth * scale));
    const targetHeight = Math.max(1, Math.round(origHeight * scale));

    const canvas = document.createElement('canvas');
    canvas.width = targetWidth;
    canvas.height = targetHeight;

    const ctx = canvas.getContext('2d');
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.drawImage(source, 0, 0, targetWidth, targetHeight);

    if (typeof source.close === 'function') {
        source.close();
    }

    let mimeType = 'image/webp';
    let ext = 'webp';
    let quality = 0.84;

    let blob = await canvasToBlob(canvas, mimeType, quality);
    if (!blob || blob.type !== 'image/webp') {
        mimeType = 'image/jpeg';
        ext = 'jpg';
        blob = await canvasToBlob(canvas, mimeType, quality);
    }

    while (blob && blob.size > maxBytes && quality > minQuality) {
        quality = Math.max(minQuality, Number((quality - 0.08).toFixed(2)));
        blob = await canvasToBlob(canvas, mimeType, quality);
    }

    const baseName = file.name.replace(/\.[^/.]+$/, '');
    const compressedFile = new File([blob], `${baseName}.${ext}`, {
        type: mimeType,
        lastModified: Date.now(),
    });

    return {
        file: compressedFile,
        originalSize: file.size,
        compressedSize: compressedFile.size,
        width: targetWidth,
        height: targetHeight,
    };
}

export function initImageCompressor() {
    const input = document.querySelector('[data-compress-images]');
    if (!input) return;

    const dropzone = document.querySelector('[data-photo-dropzone]');
    const queueBox = document.getElementById('photo-compression-queue');
    const summaryEl = document.getElementById('photo-compression-summary');
    const statusTextEl = document.getElementById('photo-compression-status');
    const submitBtns = document.querySelectorAll('[data-profile-submit]');

    const processSelectedFiles = async (rawFiles) => {
        const files = Array.from(rawFiles ?? []).filter((f) => f.type.startsWith('image/'));
        if (files.length === 0) {
            if (queueBox) queueBox.classList.add('hidden');
            return;
        }

        const limitedFiles = files.slice(0, 6);

        submitBtns.forEach((btn) => {
            btn.disabled = true;
            btn.dataset.originalLabel = btn.textContent;
            btn.textContent = `Mengompresi ${limitedFiles.length} foto...`;
        });

        if (statusTextEl) {
            statusTextEl.textContent = `Sedang mengompresi ${limitedFiles.length} foto di browser...`;
        }

        try {
            const results = [];
            for (const file of limitedFiles) {
                results.push(await compressImageFile(file));
            }

            const dt = new DataTransfer();
            results.forEach((r) => dt.items.add(r.file));
            input.files = dt.files;

            if (queueBox) {
                queueBox.innerHTML = '';
                queueBox.classList.remove('hidden');

                let totalOrig = 0;
                let totalComp = 0;

                results.forEach((res) => {
                    totalOrig += res.originalSize;
                    totalComp += res.compressedSize;
                    const savedPct = res.originalSize > 0
                        ? Math.max(0, Math.round((1 - res.compressedSize / res.originalSize) * 100))
                        : 0;

                    const card = document.createElement('div');
                    card.className = 'flex items-center gap-3 p-2.5 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)]';

                    const thumb = document.createElement('img');
                    thumb.src = URL.createObjectURL(res.file);
                    thumb.alt = res.file.name;
                    thumb.className = 'w-12 h-14 object-cover rounded-[6px] shrink-0 bg-[var(--adm-raised)]';

                    const info = document.createElement('div');
                    info.className = 'min-w-0 flex-1 space-y-0.5 text-[12px]';
                    info.innerHTML = `
                        <p class="font-medium text-[var(--adm-text)] truncate">${res.file.name}</p>
                        <p class="font-mono tabular-nums text-[var(--adm-muted)]">
                            ${formatBytes(res.originalSize)} → <span class="text-[#2F5241] font-medium">${formatBytes(res.compressedSize)}</span>
                            <span class="text-[#16A34A]">(-${savedPct}%)</span>
                        </p>
                        <p class="font-mono tabular-nums text-[11px] text-[var(--adm-muted)]">${res.width} × ${res.height} px</p>
                    `;

                    card.appendChild(thumb);
                    card.appendChild(info);
                    queueBox.appendChild(card);
                });

                if (summaryEl) {
                    const totalSaved = totalOrig > 0
                        ? Math.max(0, Math.round((1 - totalComp / totalOrig) * 100))
                        : 0;
                    summaryEl.textContent = `${results.length} foto siap diunggah · Total ${formatBytes(totalOrig)} → ${formatBytes(totalComp)} (-${totalSaved}%).`;
                }
                if (statusTextEl) {
                    statusTextEl.textContent = 'Kompresi selesai. Klik "Unggah ke Galeri" untuk menyimpan.';
                }
            }
        } catch (err) {
            console.error(err);
            if (statusTextEl) {
                statusTextEl.textContent = 'Gagal mengompresi salah satu foto. Silakan coba lagi.';
            }
        } finally {
            submitBtns.forEach((btn) => {
                btn.disabled = false;
                if (btn.dataset.originalLabel) {
                    btn.textContent = btn.dataset.originalLabel;
                }
            });
        }
    };

    input.addEventListener('change', (e) => {
        processSelectedFiles(e.target.files);
    });

    if (dropzone) {
        ['dragenter', 'dragover'].forEach((evtName) => {
            dropzone.addEventListener(evtName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.dataset.dragover = 'true';
            });
        });

        ['dragleave', 'dragend'].forEach((evtName) => {
            dropzone.addEventListener(evtName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.dataset.dragover = 'false';
            });
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.dataset.dragover = 'false';
            if (e.dataTransfer?.files?.length) {
                processSelectedFiles(e.dataTransfer.files);
            }
        });
    }
}
