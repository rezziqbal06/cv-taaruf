<section id="identitas" data-cv-section class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div data-reveal="slide-right" class="md:col-span-4 flex items-center gap-2 text-[13px] text-[var(--cv-secondary)]">
            <span class="w-1.5 h-1.5 rounded-full bg-[var(--cv-accent)]" aria-hidden="true"></span>
            <span class="font-mono text-xs text-[var(--cv-muted)] tabular-nums">01</span>
            <span>Identitas & Kondisi Fisik</span>
        </div>

        <div data-reveal="blur-up" data-reveal-delay="80" class="md:col-span-8 space-y-4">
            <h2 class="text-[24px] sm:text-[30px] leading-[1.2] tracking-[-0.02em] font-normal text-[var(--cv-text)] max-w-2xl">
                Biodata pribadi, latar pendidikan, profesi, dan kesiapan nafkah sebagai bentuk kejujuran di awal ta'aruf
            </h2>
        </div>
    </div>

    {{-- 2x2 Architectural Cards Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        {{-- Card 1: Data Pribadi --}}
        <div data-reveal="slide-right" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[var(--cv-border)] pb-3">
                <h3 class="text-[15px] font-medium text-[var(--cv-text)]">Data Pribadi</h3>
                <span class="font-mono text-xs text-[var(--cv-muted)]">01.A</span>
            </div>
            <dl class="space-y-3 text-[14px]">
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Nama Lengkap</dt>
                    <dd class="text-right font-medium text-[var(--cv-text)]">{{ $profile->full_name }}</dd>
                </div>
                @if ($profile->kunyah)
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--cv-muted)]">Kunyah</dt>
                        <dd class="text-right text-[var(--cv-text)]">{{ $profile->kunyah }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Tempat, Tgl Lahir</dt>
                    <dd class="text-right text-[var(--cv-text)]">{{ $profile->birth_place }}, {{ $profile->birth_date->translatedFormat('d M Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Usia</dt>
                    <dd class="text-right font-mono tabular-nums text-[var(--cv-text)]">{{ $profile->age }} tahun</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Status Pernikahan</dt>
                    <dd class="text-right text-[var(--cv-text)]">{{ $profile->marital_status }}</dd>
                </div>
            </dl>
        </div>

        {{-- Card 2: Domisili & Kondisi Fisik --}}
        <div data-reveal="slide-left" data-reveal-delay="90" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[var(--cv-border)] pb-3">
                <h3 class="text-[15px] font-medium text-[var(--cv-text)]">Domisili & Fisik</h3>
                <span class="font-mono text-xs text-[var(--cv-muted)]">01.B</span>
            </div>
            <dl class="space-y-3 text-[14px]">
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Domisili Sekarang</dt>
                    <dd class="text-right font-medium text-[var(--cv-text)]">{{ $profile->current_city }}</dd>
                </div>
                @if ($profile->origin_city)
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--cv-muted)]">Daerah Asal</dt>
                        <dd class="text-right text-[var(--cv-text)]">{{ $profile->origin_city }}</dd>
                    </div>
                @endif
                @php
                    $physicalSummary = collect([
                        $profile->height_cm ? "{$profile->height_cm} cm" : null,
                        $profile->weight_kg ? "{$profile->weight_kg} kg" : null,
                        $profile->blood_type ? "Gol. {$profile->blood_type}" : null,
                    ])->filter()->implode(' · ');
                @endphp
                @if (filled($physicalSummary))
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--cv-muted)]">Postur & Gol. Darah</dt>
                        <dd class="text-right font-mono tabular-nums text-[var(--cv-text)]">
                            {{ $physicalSummary }}
                        </dd>
                    </div>
                @endif
                @if ($profile->health_notes)
                    <div class="pt-1 border-t border-[var(--cv-border)] space-y-1">
                        <dt class="text-[12px] text-[var(--cv-muted)]">Catatan Kesehatan</dt>
                        <dd class="text-[13px] leading-relaxed text-[var(--cv-secondary)]">{{ $profile->health_notes }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Card 3: Pendidikan & Pekerjaan --}}
        <div data-reveal="fade-up" data-reveal-delay="120" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[var(--cv-border)] pb-3">
                <h3 class="text-[15px] font-medium text-[var(--cv-text)]">Pendidikan & Profesi</h3>
                <span class="font-mono text-xs text-[var(--cv-muted)]">01.C</span>
            </div>
            <dl class="space-y-3 text-[14px]">
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Pendidikan Terakhir</dt>
                    <dd class="text-right font-medium text-[var(--cv-text)]">{{ $profile->last_education }}</dd>
                </div>
                @if ($profile->education_institution)
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--cv-muted)]">Institusi</dt>
                        <dd class="text-right text-[var(--cv-text)]">{{ $profile->education_institution }}</dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-[var(--cv-muted)]">Pekerjaan</dt>
                    <dd class="text-right font-medium text-[var(--cv-text)]">{{ $profile->occupation }}</dd>
                </div>
            </dl>
        </div>

        {{-- Card 4: Kesiapan Nafkah & Tempat Tinggal --}}
        @if (filled($profile->income_range) || filled($profile->housing_readiness))
            <div data-reveal="zoom-in" data-reveal-delay="180" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-[var(--cv-border)] pb-3">
                    <h3 class="text-[15px] font-medium text-[var(--cv-text)]">Kesiapan Nafkah & Hunian</h3>
                    <span class="font-mono text-xs text-[var(--cv-muted)]">01.D</span>
                </div>
                <dl class="space-y-3 text-[14px]">
                    @if (filled($profile->income_range))
                        <div class="space-y-1">
                            <dt class="text-[12px] text-[var(--cv-muted)]">Kesiapan Nafkah</dt>
                            <dd class="text-[14px] leading-relaxed text-[var(--cv-text)]">{{ $profile->income_range }}</dd>
                        </div>
                    @endif
                    @if (filled($profile->housing_readiness))
                        <div class="{{ filled($profile->income_range) ? 'pt-2 border-t border-[var(--cv-border)]' : '' }} space-y-1">
                            <dt class="text-[12px] text-[var(--cv-muted)]">Rencana Tempat Tinggal</dt>
                            <dd class="text-[14px] leading-relaxed text-[var(--cv-secondary)]">{{ $profile->housing_readiness }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        @endif
    </div>

    {{-- Minimalist Editorial Visual Strip --}}
    <div data-reveal="clip-up" class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-2">
        <div class="relative aspect-[21/7] sm:aspect-[24/6] w-full rounded-[10px] overflow-hidden bg-[var(--cv-raised)]">
            <img src="{{ asset('images/cv/section-identity.webp') }}" alt="Buku catatan dan pena di atas meja batu minimalis" class="w-full h-full object-cover">
        </div>
    </div>
</section>
