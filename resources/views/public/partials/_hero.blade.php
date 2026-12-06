<section class="space-y-4" data-reveal>
    @php
        $galleryPhotos = $profile->photos;
        $hasPhotos = $galleryPhotos->isNotEmpty() && $profile->photo_visibility !== 'hidden';
        $hasMultiple = $galleryPhotos->count() > 1 && $profile->photo_visibility !== 'hidden';
        $isBlurred = $profile->photo_visibility === 'blurred';
    @endphp

    {{-- Architectural Hero Showcase Card with Clean /unslop Carousel --}}
    <div
        class="relative rounded-[20px] overflow-hidden bg-[#1D2024] text-white border border-[var(--cv-border)]"
        @if ($hasMultiple) data-hero-carousel data-total="{{ $galleryPhotos->count() }}" @endif
    >
        <div class="relative min-h-[460px] sm:min-h-[540px] flex flex-col justify-between p-4 sm:p-7">
            {{-- Carousel Slides / Single Photo / Architectural Backdrop --}}
            @if ($hasPhotos)
                <div class="absolute inset-0 overflow-hidden">
                    <div
                        data-carousel-track
                        class="flex h-full w-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
                    >
                        @foreach ($galleryPhotos as $index => $photoItem)
                            <div class="relative h-full w-full shrink-0">
                                <img
                                    src="{{ $photoItem->url }}"
                                    alt="{{ $photoItem->caption ?: 'Foto profil ' . $profile->full_name . ' (' . ($index + 1) . ')' }}"
                                    data-carousel-img
                                    data-blurred="{{ $isBlurred ? 'true' : 'false' }}"
                                    class="w-full h-full object-cover object-top transition-[filter,transform] duration-300 {{ $isBlurred ? 'blur-lg scale-105' : '' }}"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>
                <div
                    class="absolute inset-0 pointer-events-none"
                    style="background: linear-gradient(to top, rgba(17, 17, 19, 0.86) 0%, rgba(17, 17, 19, 0.28) 30%, transparent 55%);"
                    aria-hidden="true"
                ></div>
            @else
                <img
                    src="{{ asset('images/cv/hero-backdrop.webp') }}"
                    alt="Arsitektur minimalis halaman ta'aruf"
                    class="absolute inset-0 w-full h-full object-cover opacity-80"
                >
                <div
                    class="absolute inset-0 pointer-events-none"
                    style="background: linear-gradient(to top, rgba(17, 17, 19, 0.88) 0%, rgba(17, 17, 19, 0.34) 40%, rgba(17, 17, 19, 0.20) 100%);"
                    aria-hidden="true"
                ></div>
            @endif

            {{-- Hero Top Metadata --}}
            <div class="relative z-10 flex items-start justify-between gap-3">
                <div class="inline-flex items-center rounded-[10px] bg-white/95 text-[var(--cv-text)] px-3.5 py-2 shadow-[0_1px_2px_rgba(0,0,0,0.08)] max-w-[260px]">
                    <div class="min-w-0 leading-tight">
                        <p class="text-[12px] font-medium truncate">{{ $profile->ready_status }}</p>
                        <p class="text-[11px] text-[var(--cv-muted)] truncate">{{ $profile->marital_status }}</p>
                    </div>
                </div>

                <div class="flex flex-col items-end gap-2">
                    @if ($hasPhotos && $isBlurred)
                        <button
                            type="button"
                            data-toggle-photo
                            class="no-print h-8 px-3 rounded-full bg-white/95 text-[var(--cv-text)] text-[12px] font-medium hover:bg-white transition-colors duration-150 cursor-pointer"
                        >
                            Lihat Foto
                        </button>
                    @endif

                    <div class="hidden sm:block text-right text-[12px] text-white/85 font-mono tabular-nums leading-snug">
                        <p>{{ $profile->age }} tahun</p>
                        <p>{{ $profile->current_city }}</p>
                    </div>
                </div>
            </div>

            {{-- Hero Bottom Anchor --}}
            <div class="relative z-10 pt-40 sm:pt-48 space-y-3">
                @if ($hasMultiple)
                    <div class="no-print flex items-center gap-1.5" role="tablist" aria-label="Pilih foto galeri">
                        @foreach ($galleryPhotos as $index => $photoItem)
                            <button
                                type="button"
                                data-carousel-dot="{{ $index }}"
                                data-active="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="Tampilkan foto {{ $index + 1 }}"
                                class="h-1 rounded-full transition-[width,background-color] duration-200 cursor-pointer {{ $index === 0 ? 'w-5 bg-white' : 'w-2 bg-white/40 hover:bg-white/70' }}"
                            ></button>
                        @endforeach
                    </div>
                @endif

                <div>
                    <h1 class="font-sans font-medium text-[28px] sm:text-[46px] md:text-[58px] leading-[1.02] tracking-[-0.03em] text-white">
                        {{ $profile->full_name }}
                    </h1>
                </div>
            </div>
        </div>
    </div>

    {{-- Hero Tagline cleanly below Hero Portrait --}}
    @if ($profile->hero_tagline)
        <div class="rounded-[14px] border border-[var(--cv-border)] bg-[var(--cv-card)] px-4 py-3.5 sm:px-6 sm:py-4">
            <p class="text-[14px] sm:text-[15px] leading-relaxed text-[var(--cv-secondary)]">
                {{ $profile->hero_tagline }}
            </p>
        </div>
    @endif

    {{-- 5-Cell Key Anchor Strip (No truncation) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
        @php
            $anchors = [
                ['icon' => 'user-check', 'label' => 'Usia & Status', 'value' => "{$profile->age} th · " . \Illuminate\Support\Str::before($profile->marital_status, ' (')],
                ['icon' => 'map-pin', 'label' => 'Domisili', 'value' => $profile->current_city],
                ['icon' => 'graduation-cap', 'label' => 'Pendidikan', 'value' => $profile->last_education],
                ['icon' => 'briefcase', 'label' => 'Profesi', 'value' => \Illuminate\Support\Str::before($profile->occupation, ' (')],
                ['icon' => 'shield-check', 'label' => 'Manhaj', 'value' => 'Ahlus Sunnah'],
            ];
        @endphp

        @foreach ($anchors as $item)
            <div class="rounded-[12px] border border-[var(--cv-border)] bg-[var(--cv-card)] px-4 py-3 flex items-center gap-3">
                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 text-[var(--cv-muted)] shrink-0"></i>
                <div class="min-w-0">
                    <p class="text-[11px] text-[var(--cv-muted)] leading-tight">{{ $item['label'] }}</p>
                    <p class="text-[13px] font-medium text-[var(--cv-text)] leading-snug break-words">{{ $item['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
