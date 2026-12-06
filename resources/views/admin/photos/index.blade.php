@extends('layouts.admin')

@section('title', "Galeri Foto — Admin CV Ta'aruf")
@section('page_title', 'Kelola Galeri Foto')

@section('content')
    <div class="max-w-5xl space-y-6" data-photo-manager>
        {{-- Live API Status Banner (No Reload) --}}
        <div id="photo-api-toast" class="hidden rounded-[10px] border px-4 py-3 text-[14px]" role="status" aria-live="polite"></div>

        @if ($errors->any())
            <div class="rounded-[10px] border border-[#DC2626]/25 bg-[#DC2626]/8 p-4 text-[13px] text-[#991B1B] space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Section 1: Pengaturan Privasi Foto --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Mode Tampilan Foto di Halaman Publik</h2>
                <p class="text-[13px] text-[var(--adm-muted)]">Atur apakah foto ditampilkan langsung, disamarkan (blur), atau disembunyikan.</p>
            </div>

            <form action="{{ route('admin.photos.visibility') }}" method="POST" data-api-visibility-form class="flex flex-wrap items-center gap-2.5">
                @csrf
                @method('PATCH')
                <select name="photo_visibility" aria-label="Mode tampilan foto" class="h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                    <option value="visible" @selected($profile->photo_visibility === 'visible')>Tampil Jelas</option>
                    <option value="blurred" @selected($profile->photo_visibility === 'blurred')>Disamarkan (Blur) + Tombol Lihat</option>
                    <option value="hidden" @selected($profile->photo_visibility === 'hidden')>Sembunyikan Foto (Inisial Saja)</option>
                </select>
                <button type="submit" class="h-10 px-4 rounded-[8px] bg-[#111113] hover:bg-[#27272A] text-white text-[13px] font-medium transition-colors duration-150 cursor-pointer disabled:opacity-60">
                    Simpan Mode
                </button>
            </form>
        </section>

        {{-- Section 2: Tambah Foto Baru (Create via API) --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[var(--adm-border)] pb-3">
                <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Tambah Foto Baru</h2>
                <p class="text-[13px] text-[var(--adm-muted)]">Foto otomatis dikompresi di browser (maks. 1080px, &le; 350 KB/foto) sebelum diunggah.</p>
            </div>

            <form action="{{ route('admin.photos.store') }}" method="POST" enctype="multipart/form-data" data-api-upload-form class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                    <div class="md:col-span-6 space-y-2">
                        <label
                            for="photos"
                            data-photo-dropzone
                            data-dragover="false"
                            class="flex flex-col items-center justify-center gap-2 rounded-[10px] border-2 border-dashed border-[var(--adm-border)] bg-[var(--adm-bg)] px-4 py-7 text-center hover:border-[#111113]/40 data-[dragover=true]:border-[#111113] data-[dragover=true]:bg-[var(--adm-raised)] transition-colors duration-150 cursor-pointer"
                        >
                            <div class="w-9 h-9 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-card)] flex items-center justify-center text-[var(--adm-muted)]">
                                <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-[13px] font-medium text-[var(--adm-text)]">
                                    Seret & lepas foto ke sini, atau klik untuk memilih
                                </p>
                                <p class="text-[12px] text-[var(--adm-muted)]">
                                    1–6 foto sekaligus (JPG, PNG, WebP) · Kompresi otomatis
                                </p>
                            </div>
                            <input
                                id="photos"
                                name="photos[]"
                                type="file"
                                multiple
                                accept="image/jpeg,image/png,image/webp"
                                data-compress-images
                                class="sr-only"
                            >
                        </label>
                        <p id="photo-compression-status" class="text-[12px] text-[var(--adm-muted)]">
                            Dimensi maks. 1080px, target &le; 350 KB/foto.
                        </p>
                    </div>

                    <div class="md:col-span-6 space-y-3">
                        <div class="space-y-1.5">
                            <label for="caption" class="block text-[13px] font-medium text-[var(--adm-text)]">Keterangan Singkat (Opsional)</label>
                            <input id="caption" name="caption" type="text" value="{{ old('caption') }}" placeholder="Contoh: Foto formal terbaru" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                        </div>

                        <label class="inline-flex items-center gap-2 text-[13px] text-[var(--adm-secondary)] cursor-pointer">
                            <input type="checkbox" name="make_primary" value="1" class="rounded border-[var(--adm-border)]">
                            <span>Jadikan foto pertama yang diunggah sebagai Foto Utama</span>
                        </label>
                    </div>
                </div>

                <p id="photo-compression-summary" class="text-[12px] font-medium text-[#111113]"></p>
                <div id="photo-compression-queue" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5"></div>

                <div class="flex justify-end">
                    <button type="submit" data-profile-submit class="inline-flex items-center gap-2 h-10 px-5 rounded-[8px] bg-[#111113] hover:bg-[#27272A] text-white text-[13px] font-medium transition-colors duration-150 cursor-pointer disabled:opacity-60">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span>Unggah ke Galeri</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Section 3: Daftar Galeri Foto (Read, Update, Delete via API) --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[var(--adm-border)] pb-3">
                <div>
                    <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Daftar Foto Tersimpan</h2>
                    <p id="photo-gallery-count" class="text-[13px] text-[var(--adm-muted)]">Total {{ $photos->count() }} foto di galeri profil.</p>
                </div>
            </div>

            <div id="photo-gallery-empty" class="py-10 text-center space-y-2 {{ $photos->isEmpty() ? '' : 'hidden' }}">
                <p class="text-[14px] text-[var(--adm-muted)]">Belum ada foto tersimpan di galeri.</p>
                <p class="text-[12px] text-[var(--adm-muted)]">Gunakan dropzone di atas untuk mengunggah foto profil.</p>
            </div>

            <div id="photo-gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 {{ $photos->isEmpty() ? 'hidden' : '' }}">
                @foreach ($photos as $photo)
                    <article data-photo-card="{{ $photo->id }}" class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-bg)] p-3 flex flex-col justify-between gap-3">
                        <div class="space-y-2.5">
                            <div class="relative aspect-[4/5] w-full rounded-[8px] overflow-hidden bg-[var(--adm-raised)]">
                                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: 'Foto profil ' . $loop->iteration }}" class="w-full h-full object-cover transition-opacity duration-150 {{ $photo->is_visible ? '' : 'opacity-45 grayscale' }}">
                                @if ($photo->is_primary)
                                    <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-[6px] bg-[#111113] text-white text-[11px] font-medium">
                                        Foto Utama
                                    </span>
                                @endif
                                @if (! $photo->is_visible)
                                    <span class="absolute top-2.5 right-2.5 px-2 py-1 rounded-[6px] bg-white/95 border border-[var(--adm-border)] text-[11px] font-medium text-[var(--adm-secondary)]">
                                        Disembunyikan
                                    </span>
                                @endif
                            </div>

                            {{-- Show / Hide Switch --}}
                            <form action="{{ route('admin.photos.toggle', $photo) }}" method="POST" data-api-toggle class="flex items-center justify-between gap-2 px-1 py-0.5">
                                @csrf
                                @method('PATCH')
                                <span class="text-[12px] text-[var(--adm-secondary)]">
                                    {{ $photo->is_visible ? 'Tampil di CV' : 'Disembunyikan' }}
                                </span>
                                <button
                                    type="submit"
                                    role="switch"
                                    aria-checked="{{ $photo->is_visible ? 'true' : 'false' }}"
                                    aria-label="{{ $photo->is_visible ? 'Sembunyikan foto' : 'Tampilkan foto' }}"
                                    class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors duration-150 cursor-pointer {{ $photo->is_visible ? 'bg-[#111113]' : 'bg-[#D4D4D8]' }}"
                                >
                                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-transform duration-150 {{ $photo->is_visible ? 'translate-x-4.5' : 'translate-x-1' }}"></span>
                                </button>
                            </form>

                            {{-- Edit Caption Form --}}
                            <form action="{{ route('admin.photos.update', $photo) }}" method="POST" data-api-caption class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <input
                                    type="text"
                                    name="caption"
                                    value="{{ $photo->caption }}"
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
                            @if (! $photo->is_primary)
                                <form action="{{ route('admin.photos.primary', $photo) }}" method="POST" data-api-primary>
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="h-8 px-3 rounded-[6px] bg-[#111113] hover:bg-[#27272A] text-white text-[12px] font-medium cursor-pointer">
                                        Jadikan Utama
                                    </button>
                                </form>
                            @else
                                <span class="text-[12px] font-medium text-[#16A34A]">Aktif sebagai utama</span>
                            @endif

                            <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" data-api-delete>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 px-2.5 rounded-[6px] text-[12px] text-[#DC2626] hover:bg-[#DC2626]/10 transition-colors duration-150 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
