@php
    $hasFamilyDetails = filled($profile->father_info)
        || filled($profile->mother_info)
        || filled($profile->sibling_position)
        || filled($profile->family_religious_background);
    $hasPersonality = filled($profile->character_traits) || filled($profile->hobbies);
    $hasPermission = filled($profile->parents_permission_status);
@endphp

@if ($hasFamilyDetails || $hasPersonality || $hasPermission)
<section id="keluarga" data-cv-section class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div data-reveal="slide-right" class="md:col-span-4 flex items-center gap-2 text-[13px] text-[var(--cv-secondary)]">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--cv-accent)]" aria-hidden="true"></span>
            <span class="font-mono text-xs text-[var(--cv-muted)] tabular-nums">02</span>
            <span>Keluarga & Kepribadian</span>
        </div>

        <div data-reveal="fade-up" data-reveal-delay="80" class="md:col-span-8 space-y-2">
            <h2 class="text-[24px] sm:text-[30px] leading-[1.2] tracking-[-0.02em] font-normal text-[var(--cv-text)] max-w-2xl">
                Latar belakang keluarga yang mendukung serta muhasabah sifat dan aktivitas keseharian
            </h2>
        </div>
    </div>

    {{-- Asymmetric Bento Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
        @if ($hasFamilyDetails || $hasPersonality)
            <div class="{{ $hasPermission ? 'lg:col-span-7' : 'lg:col-span-12' }} flex flex-col gap-4">
                @if ($hasFamilyDetails)
                    <div data-reveal="slide-right" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-7 space-y-5 flex-1">
                        <div class="flex items-center justify-between border-b border-[var(--cv-border)] pb-3">
                            <h3 class="text-[16px] font-medium text-[var(--cv-text)]">Keluarga & Restu Orang Tua</h3>
                            <i data-lucide="users" class="w-4 h-4 text-[var(--cv-muted)]"></i>
                        </div>

                        <dl class="space-y-4 text-[14px]">
                            @if (filled($profile->father_info))
                                <div class="space-y-1">
                                    <dt class="text-[12px] text-[var(--cv-muted)]">Ayah</dt>
                                    <dd class="leading-relaxed text-[var(--cv-text)]">{{ $profile->father_info }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->mother_info))
                                <div class="space-y-1">
                                    <dt class="text-[12px] text-[var(--cv-muted)]">Ibu</dt>
                                    <dd class="leading-relaxed text-[var(--cv-text)]">{{ $profile->mother_info }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->sibling_position))
                                <div class="space-y-1">
                                    <dt class="text-[12px] text-[var(--cv-muted)]">Urutan dalam Keluarga</dt>
                                    <dd class="leading-relaxed text-[var(--cv-text)]">{{ $profile->sibling_position }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->family_religious_background))
                                <div class="space-y-1">
                                    <dt class="text-[12px] text-[var(--cv-muted)]">Kondisi Keagamaan Keluarga</dt>
                                    <dd class="leading-relaxed text-[var(--cv-secondary)]">{{ $profile->family_religious_background }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                @endif

                @if ($hasPersonality)
                    <div class="grid grid-cols-1 {{ filled($profile->character_traits) && filled($profile->hobbies) ? 'sm:grid-cols-2' : '' }} gap-4">
                        @if (filled($profile->character_traits))
                            <div data-reveal="flip-up" data-reveal-delay="80" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 space-y-2">
                                <p class="text-[12px] text-[var(--cv-muted)]">Karakter & Muhasabah Diri</p>
                                <p class="text-[14px] leading-relaxed text-[var(--cv-secondary)]">{{ $profile->character_traits }}</p>
                            </div>
                        @endif

                        @if (filled($profile->hobbies))
                            <div data-reveal="flip-up" data-reveal-delay="160" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 space-y-2">
                                <p class="text-[12px] text-[var(--cv-muted)]">Aktivitas & Hobi Bermanfaat</p>
                                <p class="text-[14px] leading-relaxed text-[var(--cv-secondary)]">{{ $profile->hobbies }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        @if ($hasPermission)
            @php
                $visiblePhotos = $profile->photos->where('is_visible', true)->values();
                $secondaryPhoto = ($visiblePhotos->count() > 1 && $profile->photo_visibility === 'visible')
                    ? $visiblePhotos->skip(1)->first()
                    : null;
            @endphp

            <div data-reveal="zoom-out" data-reveal-delay="120" class="{{ ($hasFamilyDetails || $hasPersonality) ? 'lg:col-span-5' : 'lg:col-span-12' }} relative rounded-[16px] overflow-hidden bg-[#191A1D] text-white p-6 sm:p-8 flex flex-col justify-between min-h-[340px]">
                <img
                    src="{{ $secondaryPhoto ? $secondaryPhoto->url : asset('images/cv/section-family.webp') }}"
                    alt="{{ $secondaryPhoto ? 'Foto tambahan ' . $profile->full_name : 'Suasana rumah tangga yang tenang' }}"
                    class="absolute inset-0 w-full h-full object-cover opacity-70"
                >
                <div class="absolute inset-0 cv-scrim-family" aria-hidden="true"></div>

                <div class="relative z-10 flex items-center justify-between text-xs text-white/80">
                    <span>Restu & Dukungan Keluarga</span>
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>

                <div class="relative z-10 space-y-3 pt-20">
                    <p class="text-[20px] sm:text-[23px] font-medium leading-[1.3] text-white">
                        {{ $profile->parents_permission_status }}
                    </p>
                    <p class="text-[13px] text-white/75">
                        Keluarga menyambut komunikasi ta'aruf melalui wali atau perantara resmi.
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>
@endif
