<section id="visi-kriteria" data-cv-section data-reveal class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-4 flex items-center gap-2 text-[13px] text-[var(--cv-secondary)]">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--cv-accent)]" aria-hidden="true"></span>
            <span class="font-mono text-xs text-[var(--cv-muted)] tabular-nums">04</span>
            <span>Visi & Kriteria Pasangan</span>
        </div>

        <div class="md:col-span-8">
            <h2 class="text-[24px] sm:text-[30px] leading-[1.2] tracking-[-0.02em] font-normal text-[var(--cv-text)] max-w-2xl">
                Arah rumah tangga sakinah mawaddah wa rahmah serta kriteria calon pendamping yang diharapkan
            </h2>
        </div>
    </div>

    {{-- Editorial Showcase Cards --}}
    @php
        $hasCard1 = filled($profile->marriage_vision) || filled($profile->post_marriage_plan);
        $hasCard2 = filled($profile->wife_criteria);
        $hasCard3 = filled($profile->flexible_criteria);
        $cardCount = ($hasCard1 ? 1 : 0) + ($hasCard2 ? 1 : 0) + ($hasCard3 ? 1 : 0);
        $gridCols = $cardCount === 3 ? 'md:grid-cols-3' : ($cardCount === 2 ? 'md:grid-cols-2' : 'md:grid-cols-1');
    @endphp

    <div class="grid grid-cols-1 {{ $gridCols }} gap-4 items-stretch">
        @if ($hasCard1)
            {{-- Card 01: Visi Rumah Tangga --}}
            <article class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[var(--cv-accent)] text-white inline-flex items-center justify-center font-mono text-[10px]">01</span>
                            <h3 class="text-[16px] font-medium text-[var(--cv-text)]">Visi Pernikahan</h3>
                        </div>
                        <i data-lucide="compass" class="w-4 h-4 text-[var(--cv-muted)]"></i>
                    </div>
                    @if (filled($profile->marriage_vision))
                        <p class="text-[14px] leading-[1.7] text-[var(--cv-secondary)] whitespace-pre-line">
                            {{ $profile->marriage_vision }}
                        </p>
                    @endif
                </div>

                @if (filled($profile->post_marriage_plan))
                    <div class="pt-4 border-t border-[var(--cv-border)] space-y-1.5">
                        <p class="text-[12px] font-medium text-[var(--cv-text)]">Rencana Pasca Menikah</p>
                        <p class="text-[13px] leading-relaxed text-[var(--cv-muted)] whitespace-pre-line">
                            {{ $profile->post_marriage_plan }}
                        </p>
                    </div>
                @endif
            </article>
        @endif

        @if ($hasCard2)
            {{-- Card 02: Kriteria Utama (Featured Center Card) --}}
            <article class="rounded-[16px] bg-[var(--cv-dark)] text-white p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[var(--cv-accent-light)] text-white inline-flex items-center justify-center font-mono text-[10px]">02</span>
                            <h3 class="text-[16px] font-medium text-white">Kriteria Pasangan</h3>
                        </div>
                        <i data-lucide="heart-handshake" class="w-4 h-4 text-white/60"></i>
                    </div>
                    <p class="text-[14px] leading-[1.75] text-[#E4E4E7] whitespace-pre-line">
                        {{ $profile->wife_criteria }}
                    </p>
                </div>

                <div class="pt-4 border-t border-[var(--cv-border-dark)] flex items-center justify-between text-[12px] text-[#A1A1AA]">
                    <span>Prioritas: Agama & Akhlak</span>
                    <span>Sesuai Sunnah</span>
                </div>
            </article>
        @endif

        @if ($hasCard3)
            {{-- Card 03: Hal yang Fleksibel --}}
            <article class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-6 space-y-4 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-[var(--cv-accent)] text-white inline-flex items-center justify-center font-mono text-[10px]">03</span>
                            <h3 class="text-[16px] font-medium text-[var(--cv-text)]">Hal yang Fleksibel</h3>
                        </div>
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[var(--cv-muted)]"></i>
                    </div>

                    <div class="aspect-[16/10] w-full rounded-[10px] overflow-hidden bg-[var(--cv-bg)]">
                        <img src="{{ asset('images/cv/section-vision.webp') }}" alt="Ranting zaitun di dalam vas keramik minimalis" class="w-full h-full object-cover">
                    </div>

                    <p class="text-[14px] leading-[1.7] text-[var(--cv-secondary)] whitespace-pre-line">
                        {{ $profile->flexible_criteria }}
                    </p>
                </div>

                <div class="no-print pt-4 border-t border-[var(--cv-border)] flex items-center gap-1.5">
                    <a href="#perantara" data-section-link class="inline-flex items-center justify-center h-9 px-4 rounded-full bg-[var(--cv-dark)] hover:bg-[#27272A] text-white text-[12px] font-medium transition-colors duration-150">
                        Lanjut ke Perantara
                    </a>
                    <a href="#perantara" data-section-link aria-label="Menuju perantara" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[var(--cv-accent)] hover:bg-[var(--cv-accent-hover)] text-white transition-colors duration-150">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </article>
        @endif
    </div>
</section>
