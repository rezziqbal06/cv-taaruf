/**
 * Non-reloading API controller for /admin/foto gallery CRUD actions.
 */

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function renderPhotoCard(photo, index) {
    const caption = escapeHtml(photo.caption);
    const alt = caption || `Foto profil ${index + 1}`;
    const hiddenClass = photo.is_visible ? '' : 'opacity-45 grayscale';
    const primaryBadge = photo.is_primary
        ? `<span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-[6px] bg-[#111113] text-white text-[11px] font-medium">Foto Utama</span>`
        : '';
    const hiddenBadge = !photo.is_visible
        ? `<span class="absolute top-2.5 right-2.5 px-2 py-1 rounded-[6px] bg-white/95 border border-[var(--adm-border)] text-[11px] font-medium text-[var(--adm-secondary)]">Disembunyikan</span>`
        : '';

    const primaryAction = !photo.is_primary
        ? `<form action="${escapeHtml(photo.primary_url)}" method="POST" data-api-primary>
                <button type="submit" class="h-8 px-3 rounded-[6px] bg-[#111113] hover:bg-[#27272A] text-white text-[12px] font-medium cursor-pointer">
                    Jadikan Utama
                </button>
           </form>`
        : `<span class="text-[12px] font-medium text-[#16A34A]">Aktif sebagai utama</span>`;

    return `
        <article data-photo-card="${photo.id}" class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-bg)] p-3 flex flex-col justify-between gap-3">
            <div class="space-y-2.5">
                <div class="relative aspect-[4/5] w-full rounded-[8px] overflow-hidden bg-[var(--adm-raised)]">
                    <img src="${escapeHtml(photo.url)}" alt="${alt}" class="w-full h-full object-cover transition-opacity duration-150 ${hiddenClass}">
                    ${primaryBadge}
                    ${hiddenBadge}
                </div>

                <form action="${escapeHtml(photo.toggle_url)}" method="POST" data-api-toggle class="flex items-center justify-between gap-2 px-1 py-0.5">
                    <span class="text-[12px] text-[var(--adm-secondary)]">${photo.is_visible ? 'Tampil di CV' : 'Disembunyikan'}</span>
                    <button
                        type="submit"
                        role="switch"
                        aria-checked="${photo.is_visible ? 'true' : 'false'}"
                        aria-label="${photo.is_visible ? 'Sembunyikan foto' : 'Tampilkan foto'}"
                        class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-150 cursor-pointer ${photo.is_visible ? 'bg-[#111113]' : 'bg-[#D4D4D8]'}"
                    >
                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-transform duration-150 ${photo.is_visible ? 'translate-x-4.5' : 'translate-x-1'}"></span>
                    </button>
                </form>

                <form action="${escapeHtml(photo.update_url)}" method="POST" data-api-caption class="flex items-center gap-1.5">
                    <input
                        type="text"
                        name="caption"
                        value="${caption}"
                        placeholder="Tambah keterangan..."
                        aria-label="Keterangan foto"
                        class="flex-1 min-w-0 h-8 px-2.5 rounded-[6px] border border-[var(--adm-border)] bg-[var(--adm-card)] text-[12px]"
                    >
                    <button type="submit" class="h-8 px-2.5 rounded-[6px] border border-[var(--adm-border)] bg-[var(--adm-card)] hover:bg-[var(--adm-raised)] text-[12px] font-medium cursor-pointer shrink-0">
                        Simpan
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-between gap-2 pt-2 border-t border-[var(--adm-border)]">
                ${primaryAction}
                <form action="${escapeHtml(photo.destroy_url)}" method="POST" data-api-delete>
                    <button type="submit" class="h-8 px-2.5 rounded-[6px] text-[12px] text-[#DC2626] hover:bg-[#DC2626]/10 transition-colors duration-150 cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        </article>
    `;
}

export function initAdminPhotoApi() {
    const manager = document.querySelector('[data-photo-manager]');
    if (!manager) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    const toast = document.getElementById('photo-api-toast');
    const grid = document.getElementById('photo-gallery-grid');
    const emptyState = document.getElementById('photo-gallery-empty');
    const countLabel = document.getElementById('photo-gallery-count');

    const showToast = (message, isError = false) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.remove(
            'hidden',
            'border-[#16A34A]/25', 'bg-[#16A34A]/8', 'text-[#166534]',
            'border-[#DC2626]/25', 'bg-[#DC2626]/8', 'text-[#991B1B]'
        );
        if (isError) {
            toast.classList.add('border-[#DC2626]/25', 'bg-[#DC2626]/8', 'text-[#991B1B]');
        } else {
            toast.classList.add('border-[#16A34A]/25', 'bg-[#16A34A]/8', 'text-[#166534]');
        }
    };

    const renderGallery = (photos) => {
        if (countLabel) {
            countLabel.textContent = `Total ${photos.length} foto di galeri profil.`;
        }
        if (!grid || !emptyState) return;

        if (photos.length === 0) {
            grid.innerHTML = '';
            grid.classList.add('hidden');
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        grid.classList.remove('hidden');
        grid.innerHTML = photos.map((photo, index) => renderPhotoCard(photo, index)).join('');
    };

    const apiFetch = async (url, { method = 'POST', body = null } = {}) => {
        const headers = {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        };

        const response = await fetch(url, {
            method,
            headers,
            body,
        });

        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
            throw new Error(firstError || data?.message || 'Terjadi kesalahan saat memproses permintaan.');
        }

        return data;
    };

    // 1. Update global photo visibility mode
    const visibilityForm = manager.querySelector('[data-api-visibility-form]');
    visibilityForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = visibilityForm.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const formData = new FormData(visibilityForm);
            formData.set('_method', 'PATCH');
            const data = await apiFetch(visibilityForm.action, { method: 'POST', body: formData });
            showToast(data.message);
        } catch (err) {
            showToast(err.message, true);
        } finally {
            if (btn) btn.disabled = false;
        }
    });

    // 2. Upload compressed photos via API
    const uploadForm = manager.querySelector('[data-api-upload-form]');
    uploadForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fileInput = uploadForm.querySelector('[data-compress-images]');
        if (!fileInput?.files?.length) {
            showToast('Pilih minimal satu foto untuk diunggah.', true);
            return;
        }

        const btn = uploadForm.querySelector('[data-profile-submit]');
        const origText = btn?.textContent;
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Mengunggah...';
        }

        try {
            const formData = new FormData(uploadForm);
            const data = await apiFetch(uploadForm.action, { method: 'POST', body: formData });
            renderGallery(data.photos || []);
            showToast(data.message);

            uploadForm.reset();
            const queueBox = document.getElementById('photo-compression-queue');
            const summaryEl = document.getElementById('photo-compression-summary');
            const statusTextEl = document.getElementById('photo-compression-status');
            if (queueBox) {
                queueBox.innerHTML = '';
                queueBox.classList.add('hidden');
            }
            if (summaryEl) summaryEl.textContent = '';
            if (statusTextEl) statusTextEl.textContent = 'Dimensi maks. 1080px, target ≤ 350 KB/foto.';
        } catch (err) {
            showToast(err.message, true);
        } finally {
            if (btn) {
                btn.disabled = false;
                if (origText) btn.textContent = origText;
            }
        }
    });

    // 3. Delegated actions on gallery cards (toggle, caption, primary, delete)
    manager.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;

        // Toggle Show / Hide
        if (form.matches('[data-api-toggle]')) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                const formData = new FormData();
                formData.set('_method', 'PATCH');
                const data = await apiFetch(form.action, { method: 'POST', body: formData });

                const card = form.closest('[data-photo-card]');
                if (card && data.photo) {
                    const index = Array.from(grid?.children ?? []).indexOf(card);
                    card.outerHTML = renderPhotoCard(data.photo, Math.max(0, index));
                }
                showToast(data.message);
            } catch (err) {
                showToast(err.message, true);
                if (btn) btn.disabled = false;
            }
            return;
        }

        // Update Caption
        if (form.matches('[data-api-caption]')) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                const formData = new FormData(form);
                formData.set('_method', 'PATCH');
                const data = await apiFetch(form.action, { method: 'POST', body: formData });
                showToast(data.message);
            } catch (err) {
                showToast(err.message, true);
            } finally {
                if (btn) btn.disabled = false;
            }
            return;
        }

        // Set Primary
        if (form.matches('[data-api-primary]')) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                const formData = new FormData();
                formData.set('_method', 'PATCH');
                const data = await apiFetch(form.action, { method: 'POST', body: formData });
                renderGallery(data.photos || []);
                showToast(data.message);
            } catch (err) {
                showToast(err.message, true);
                if (btn) btn.disabled = false;
            }
            return;
        }

        // Delete Photo
        if (form.matches('[data-api-delete]')) {
            e.preventDefault();
            if (!window.confirm('Hapus foto ini dari galeri?')) return;

            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                const formData = new FormData();
                formData.set('_method', 'DELETE');
                const data = await apiFetch(form.action, { method: 'POST', body: formData });
                renderGallery(data.photos || []);
                showToast(data.message);
            } catch (err) {
                showToast(err.message, true);
                if (btn) btn.disabled = false;
            }
        }
    });
}
