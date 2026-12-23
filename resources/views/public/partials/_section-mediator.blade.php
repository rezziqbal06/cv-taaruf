<section id="perantara" data-cv-section class="space-y-10">
    {{-- Upper Split: Mediator Details + Adab FAQ Accordion (Mirroring FAQ Split in Reference) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 space-y-5">
            <div data-reveal="slide-right" class="flex items-center gap-2 text-[13px] text-[var(--cv-secondary)]">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--cv-accent)]" aria-hidden="true"></span>
                <span class="font-mono text-xs text-[var(--cv-muted)] tabular-nums">05</span>
                <span>Kontak Perantara & Tanya Jawab</span>
            </div>

            <h2 data-reveal="blur-up" data-reveal-delay="80" class="text-[24px] sm:text-[30px] leading-[1.2] tracking-[-0.02em] font-normal text-[var(--cv-text)]">
                Menjaga adab syar'i melalui perantara resmi dan wali
            </h2>

            {{-- Hidden: Perantara Resmi card
            <div class="rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-6 space-y-4">
                <div class="space-y-1">
                    <p class="text-[12px] text-[var(--cv-muted)]">Perantara Resmi</p>
                    <h3 class="text-[17px] font-medium text-[var(--cv-text)]">{{ $profile->mediator_name }}</h3>
                    <p class="text-[13px] text-[var(--cv-secondary)]">{{ $profile->mediator_relation }}</p>
                </div>

                <dl class="space-y-2.5 border-t border-[var(--cv-border)] pt-3.5 text-[14px]">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[var(--cv-muted)]">WhatsApp</dt>
                        <dd class="font-mono tabular-nums text-[var(--cv-text)]">{{ $profile->mediator_whatsapp }}</dd>
                    </div>
                    @if ($profile->mediator_email)
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[var(--cv-muted)]">Email</dt>
                            <dd class="text-[var(--cv-text)] truncate">{{ $profile->mediator_email }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($profile->mediator_notes)
                    <p class="text-[13px] leading-relaxed text-[var(--cv-secondary)] bg-[var(--cv-bg)] rounded-[8px] p-3 border border-[var(--cv-border)]">
                        {{ $profile->mediator_notes }}
                    </p>
                @endif

                <div class="no-print flex items-center gap-1.5 pt-1">
                    <a
                        href="{{ $profile->whatsapp_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex-1 inline-flex items-center justify-center gap-2 h-10 px-4 rounded-full bg-[var(--cv-dark)] hover:bg-[#27272A] text-white text-[13px] font-medium transition-colors duration-150"
                    >
                        <span>Hubungi via WhatsApp</span>
                    </a>
                    <a
                        href="{{ $profile->whatsapp_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Buka WhatsApp Perantara"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[var(--cv-accent)] hover:bg-[var(--cv-accent-hover)] text-white transition-colors duration-150 shrink-0"
                    >
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
            --}}

            <div data-reveal="clip-up" data-reveal-delay="120" class="hidden lg:block rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-2">
                <div class="aspect-[16/10] w-full rounded-[10px] overflow-hidden bg-[var(--cv-raised)]">
                    <img src="{{ asset('images/cv/hero-backdrop.webp') }}" alt="Halaman batu arsitektur minimalis dalam cahaya pagi" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        {{-- Right: Interactive Adab FAQ Accordion + Pengajuan Form --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Adab & FAQ Accordion --}}
            <div data-reveal="fade-up" class="no-print rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] divide-y divide-[var(--cv-border)]">
                @php
                    $faqs = [
                        [
                            'q' => 'Bagaimana alur komunikasi awal proses ta\'aruf?',
                            'a' => 'Seluruh komunikasi awal dilakukan melalui wali atau perantara resmi yang tercantum di halaman ini, tanpa berkhalwat atau pesan pribadi langsung antara calon ikhwan dan akhwat.',
                        ],
                        [
                            'q' => 'Apakah foto dan data pribadi pihak akhwat terjaga amanahnya?',
                            'a' => 'InsyaAllah seluruh CV, informasi wali, serta data yang dikirimkan melalui formulir ini hanya diakses oleh pemilik profil dan perantara resmi, tidak disebarkan ke pihak lain.',
                        ],
                        [
                            'q' => 'Bagaimana ketentuan nadzor apabila ada kecocokan awal?',
                            'a' => 'Nadzor dilakukan setelah kedua pihak mempelajari biodata dan mendapat izin wali, dengan didampingi mahram/wali di tempat yang aman dan menjaga adab syar\'i.',
                        ],
                    ];
                @endphp

                @foreach ($faqs as $idx => $faq)
                    <div>
                        <button
                            type="button"
                            data-accordion-trigger
                            aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-controls="faq-panel-{{ $idx }}"
                            class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left text-[14px] font-medium text-[var(--cv-text)] hover:bg-[var(--cv-bg)]/60 transition-colors duration-150 cursor-pointer"
                        >
                            <span>{{ $faq['q'] }}</span>
                            <i data-lucide="plus" data-accordion-icon class="w-4 h-4 text-[var(--cv-muted)] shrink-0 transition-transform duration-200 {{ $idx === 0 ? 'rotate-45' : '' }}"></i>
                        </button>
                        <div id="faq-panel-{{ $idx }}" class="{{ $idx === 0 ? '' : 'hidden' }} px-5 pb-4 text-[13px] leading-relaxed text-[var(--cv-secondary)]">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Direct Ta'aruf Inquiry Form --}}
            <div data-reveal="zoom-in" data-reveal-delay="120" class="no-print rounded-[16px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-5 sm:p-7 space-y-5">
                <div class="space-y-1">
                    <h3 class="text-[17px] font-medium text-[var(--cv-text)]">Formulir Pengajuan Ta'aruf</h3>
                    <p class="text-[13px] text-[var(--cv-secondary)]">
                        Diisi oleh wali, orang tua, atau perantara pihak akhwat. Data dikirim langsung ke panel perantara.
                    </p>
                </div>

                @if (session('inquiry_success'))
                    <div class="rounded-[10px] border border-[#16A34A]/25 bg-[#16A34A]/8 p-4 space-y-3 text-[14px] text-[#166534]">
                        <p>{{ session('inquiry_success') }}</p>
                        @if (session('inquiry_whatsapp_url'))
                            <div>
                                <a
                                    id="inquiry-whatsapp-redirect"
                                    href="{{ session('inquiry_whatsapp_url') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-auto-open-whatsapp
                                    class="inline-flex items-center justify-center gap-2 h-9 px-4 rounded-full bg-[#16A34A] hover:bg-[#15803D] text-white text-[13px] font-medium transition-colors duration-150"
                                >
                                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                                    <span>Kirim ke WhatsApp Perantara</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-[10px] border border-[#DC2626]/25 bg-[#DC2626]/8 p-4 text-[13px] text-[#991B1B] space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('cv.inquiry.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_inquiry_ts" value="{{ \App\Http\Requests\StoreTaarufInquiryRequest::issueFormToken() }}">
                    <div class="hidden" aria-hidden="true">
                        <label for="website_url">Situs Web</label>
                        <input id="website_url" name="website_url" type="text" value="" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="sender_name" class="block text-[13px] font-medium text-[var(--cv-text)]">Nama Pengaju / Wali</label>
                            <input id="sender_name" name="sender_name" type="text" required value="{{ old('sender_name') }}" placeholder="Bapak Abdullah" class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                        </div>

                        <div class="space-y-1.5">
                            <label for="sender_role" class="block text-[13px] font-medium text-[var(--cv-text)]">Peran Pengaju</label>
                            <select id="sender_role" name="sender_role" required class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                                <option value="Wali / Orang Tua" @selected(old('sender_role') === 'Wali / Orang Tua')>Wali / Orang Tua</option>
                                <option value="Perantara / Ustadz" @selected(old('sender_role') === 'Perantara / Ustadz')>Perantara / Ustadz</option>
                                <option value="Pihak Keluarga" @selected(old('sender_role') === 'Pihak Keluarga')>Pihak Keluarga</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label for="candidate_name" class="block text-[13px] font-medium text-[var(--cv-text)]">Nama / Inisial Akhwat</label>
                            <input id="candidate_name" name="candidate_name" type="text" required value="{{ old('candidate_name') }}" placeholder="Fulanah" class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                        </div>

                        <div class="space-y-1.5">
                            <label for="candidate_age" class="block text-[13px] font-medium text-[var(--cv-text)]">Usia (Tahun)</label>
                            <input id="candidate_age" name="candidate_age" type="number" min="17" max="65" value="{{ old('candidate_age') }}" placeholder="23" class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] font-mono tabular-nums text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                        </div>

                        <div class="space-y-1.5">
                            <label for="candidate_city" class="block text-[13px] font-medium text-[var(--cv-text)]">Domisili</label>
                            <input id="candidate_city" name="candidate_city" type="text" value="{{ old('candidate_city') }}" placeholder="Bandung" class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="whatsapp_number" class="block text-[13px] font-medium text-[var(--cv-text)]">WhatsApp Wali / Perantara</label>
                            <input id="whatsapp_number" name="whatsapp_number" type="text" required value="{{ old('whatsapp_number') }}" placeholder="0812xxxxxxxx" class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] font-mono tabular-nums text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                        </div>

                        <div class="space-y-1.5">
                            <label for="cv_link" class="block text-[13px] font-medium text-[var(--cv-text)]">Tautan CV Akhwat (Opsional)</label>
                            <input id="cv_link" name="cv_link" type="url" value="{{ old('cv_link') }}" placeholder="https://drive.google.com/..." class="w-full h-10 px-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="message" class="block text-[13px] font-medium text-[var(--cv-text)]">Pesan Pengantar</label>
                        <textarea id="message" name="message" rows="3" required placeholder="Assalamu'alaikum. Kami bermaksud menyampaikan ketertarikan untuk proses ta'aruf..." class="w-full p-3 rounded-[8px] border border-[var(--cv-border)] bg-[var(--cv-bg)] text-[14px] leading-relaxed text-[var(--cv-text)] focus:outline-none focus:border-[var(--cv-accent)]">{{ old('message') }}</textarea>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 h-10 px-5 rounded-full bg-[var(--cv-dark)] hover:bg-[#27272A] text-white text-[13px] font-medium transition-colors duration-150 cursor-pointer">
                            <span>Kirim Pengajuan Ta'aruf</span>
                        </button>
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[var(--cv-accent)] text-white shrink-0" aria-hidden="true">
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
