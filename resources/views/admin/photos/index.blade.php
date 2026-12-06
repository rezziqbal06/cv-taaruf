@extends('layouts.admin')

@section('title', "Galeri Foto — Admin CV Ta'aruf")
@section('page_title', 'Kelola Galeri Foto')

@section('content')
    @if ($errors->any())
        <div class="rounded-[10px] border border-[#DC2626]/25 bg-[#DC2626]/8 p-4 text-[13px] text-[#991B1B] space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="max-w-5xl space-y-6">
        {{-- Section 1: Pengaturan Privasi Foto --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Mode Tampilan Foto di Halaman Publik</h2>
                <p class="text-[13px] text-[var(--adm-muted)]">Atur apakah foto ditampilkan langsung, disamarkan (blur), atau disembunyikan.</p>
            </div>

            <form action="{{ route('admin.photos.visibility') }}" method="POST" class="flex flex-wrap items-center gap-2.5">
                @csrf
                @method('PATCH')
                <select name="photo_visibility" aria-label="Mode tampilan foto" class="h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                    <option value="visible" @selected($profile->photo_visibility === 'visible')>Tampil Jelas</option>
                    <option value="blurred" @selected($profile->photo_visibility === 'blurred')>Disamarkan (Blur) + Tombol Lihat</option>
                    <option value="hidden" @selected($profile->photo_visibility === 'hidden')>Sembunyikan Foto (Inisial Saja)</option>
                </select>
                <button type="submit" class="h-10 px-4 rounded-[8px] bg-[#111113] hover:bg-[#27272A] text-white text-[13px] font-medium transition-colors duration-150 cursor-pointer">
                    Simpan Mode
                </button>
            </form>
        </section>

        {{-- Section 2: Tambah Foto Baru (Create) --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[var(--adm-border)] pb-3">
                <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Tambah Foto Baru</h2>
                <p class="text-[13px] text-[var(--adm-muted)]">Foto otomatis dikompresi di browser (maks. 1080px, &le; 350 KB/foto) sebelum diunggah.</p>
            </div>

            <form action="{{ route('admin.photos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                    <div class="md:col-span-6 space-y-2">
                        <label for="photos" class="block text-[13px] font-medium text-[var(--adm-text)]">Pilih Foto (1–6 foto sekaligus)</label>
                        <input
                            id="photos"
                            name="photos[]"
                            type="file"
                            multiple
                            required
                            accept="image/jpeg,image/png,image/webp"
                            data-compress-images
                            class="block w-full text-[13px] text-[var(--adm-secondary)] file:mr-3 file:h-9 file:px-3.5 file:rounded-[8px] file:border file:border-[var(--adm-border)] file:bg-[var(--adm-raised)] file:text-[13px] file:font-medium file:text-[var(--adm-text)] hover:file:bg-[#E4E4E7] cursor-pointer"
                        >
                        <p id="photo-compression-status" class="text-[12px] text-[var(--adm-muted)]">
                            Format didukung: JPG, PNG, WebP.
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

        {{-- Section 3: Daftar Galeri Foto (Read, Update, Delete) --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[var(--adm-border)] pb-3">
                <div>
                    <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Daftar Foto Tersimpan</h2>
                    <p class="text-[13px] text-[var(--adm-muted)]">Total {{ $photos->count() }} foto di galeri profil.</p>
                </div>
            </div>

            @if ($photos->isEmpty())
                <div class="py-10 text-center space-y-2">
                    <p class="text-[14px] text-[var(--adm-muted)]">Belum ada foto tersimpan di galeri.</p>
                    <p class="text-[12px] text-[var(--adm-muted)]">Gunakan formulir di atas untuk mengunggah foto profil.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($photos as $photo)
                        <article class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-bg)] p-3 flex flex-col justify-between gap-3">
                            <div class="space-y-2.5">
                                <div class="relative aspect-[4/5] w-full rounded-[8px] overflow-hidden bg-[var(--adm-raised)]">
                                    <img src="{{ $photo->url }}" alt="{{ $photo->caption ?: 'Foto profil ' . $loop->iteration }}" class="w-full h-full object-cover">
                                    @if ($photo->is_primary)
                                        <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-[6px] bg-[#111113] text-white text-[11px] font-medium">
                                            Foto Utama
                                        </span>
                                    @endif
                                </div>

                                {{-- Edit Caption Form --}}
                                <form action="{{ route('admin.photos.update', $photo) }}" method="POST" class="flex items-center gap-1.5">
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
                                    <form action="{{ route('admin.photos.primary', $photo) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="h-8 px-3 rounded-[6px] bg-[#111113] hover:bg-[#27272A] text-white text-[12px] font-medium cursor-pointer">
                                            Jadikan Utama
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[12px] font-medium text-[#16A34A]">Aktif sebagai utama</span>
                                @endif

                                <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?')">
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
            @endif
        </section>
    </div>
@endsection
