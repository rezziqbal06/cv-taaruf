<section id="manhaj" data-cv-section data-reveal class="rounded-[20px] bg-[var(--cv-dark)] text-[#F4F4F5] p-6 sm:p-10 lg:p-12 space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
        <div class="md:col-span-8 space-y-3">
            <div class="flex items-center gap-2 text-[13px] text-[#A1A1AA]">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--cv-accent-light)]" aria-hidden="true"></span>
                <span class="font-mono text-xs tabular-nums">03</span>
                <span>Manhaj, Aqidah & Ibadah</span>
            </div>
            <h2 class="text-[24px] sm:text-[32px] leading-[1.18] tracking-[-0.02em] font-normal text-white max-w-2xl">
                Prinsip beragama di atas Al-Qur'an dan As-Sunnah sesuai pemahaman Salafush Shalih
            </h2>
        </div>

        <div class="no-print md:col-span-4 flex md:justify-end items-center gap-1.5">
            <a href="#visi-kriteria" data-section-link class="inline-flex items-center justify-center h-9 px-4 rounded-full bg-white text-[var(--cv-dark)] text-[12px] font-medium hover:bg-[#E4E4E7] transition-colors duration-150">
                Lihat Visi & Kriteria
            </a>
            <a href="#visi-kriteria" data-section-link aria-label="Menuju bagian visi dan kriteria" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[var(--cv-accent)] hover:bg-[var(--cv-accent-light)] text-white transition-colors duration-150">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>

    @php
        $manhajBlocks = collect([
            [
                'num' => '01',
                'title' => 'Aqidah & Kajian Rutin',
                'text' => trim(collect([$profile->manhaj_aqidah, $profile->regular_studies])->filter()->implode("\n\n")),
                'tags' => ['Ahlus Sunnah', 'Manhaj Salaf', 'Majelis Ilmu'],
            ],
            [
                'num' => '02',
                'title' => 'Ibadah Wajib & Sunnah',
                'text' => trim(collect([$profile->obligatory_worship, $profile->sunnah_habits])->filter()->implode("\n\n")),
                'tags' => ['Shalat Berjamaah', 'Rawatib', 'Tilawah Harian', 'Puasa Sunnah'],
            ],
            [
                'num' => '03',
                'title' => 'Penampilan & Adab Harian',
                'text' => trim((string) $profile->syari_appearance),
                'tags' => ['Laa Isbal', 'Jenggot', 'Bebas Rokok & Musik'],
            ],
            [
                'num' => '04',
                'title' => 'Adab & Mekanisme Ta\'aruf',
                'text' => trim((string) $profile->taaruf_mechanism),
                'tags' => ['Tanpa Khalwat', 'Via Wali / Perantara', 'Nadzor Syar\'i'],
            ],
        ])->filter(fn ($block) => filled($block['text']))->values();
    @endphp

    <div class="divide-y divide-[var(--cv-border-dark)] border-t border-[var(--cv-border-dark)]">
        @foreach ($manhajBlocks as $block)
            <div class="py-7 grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                <div class="md:col-span-4 space-y-2.5">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[var(--cv-accent)] text-white font-mono text-[11px] tabular-nums">
                        {{ $block['num'] }}
                    </span>
                    <h3 class="text-[20px] sm:text-[22px] font-normal text-white">
                        {{ $block['title'] }}
                    </h3>
                </div>

                <div class="{{ $loop->first ? 'md:col-span-5' : 'md:col-span-8' }} space-y-4">
                    <p class="text-[14px] sm:text-[15px] leading-[1.7] text-[#D4D4D8] whitespace-pre-line">
                        {{ $block['text'] }}
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($block['tags'] as $tag)
                            <span class="inline-flex items-center h-7 px-3 rounded-full border border-[var(--cv-border-dark)] bg-white/[0.04] text-[12px] text-[#A1A1AA]">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>

                @if ($loop->first)
                    <div class="md:col-span-3">
                        <div class="aspect-[16/10] w-full rounded-[12px] overflow-hidden border border-[var(--cv-border-dark)] bg-[var(--cv-dark-card)]">
                            <img src="{{ asset('images/cv/section-manhaj.webp') }}" alt="Lembaran kitab terbuka dalam cahaya lembut" class="w-full h-full object-cover">
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>
