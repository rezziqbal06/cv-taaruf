@extends('layouts.public')

@section('title', $profile && $profile->is_published ? "CV Ta'aruf — {$profile->full_name}" : "CV Ta'aruf Syar'i")

@section('content')
    @if (! $profile || (! $profile->is_published && ! auth()->check()))
        <main class="min-h-screen flex items-center justify-center px-4 py-16">
            <div class="max-w-md w-full rounded-[20px] border border-[var(--cv-border)] bg-[var(--cv-card)] p-8 text-center space-y-4">
                <div class="mx-auto w-10 h-10 rounded-[10px] bg-[var(--cv-raised)] flex items-center justify-center text-[var(--cv-muted)]">
                    <i data-lucide="file-lock-2" class="w-5 h-5"></i>
                </div>
                <h1 class="text-2xl font-medium text-[var(--cv-text)]">Halaman CV belum dipublikasikan</h1>
                <p class="text-sm leading-relaxed text-[var(--cv-secondary)]">
                    Biodata ta'aruf sedang dalam pembaruan atau ditangguhkan sementara oleh pemilik profil.
                </p>
                <div class="pt-2">
                    <a href="{{ route('admin.login') }}" class="inline-flex items-center justify-center h-10 px-5 rounded-full bg-[var(--cv-dark)] text-white text-sm font-medium hover:bg-[#27272A] transition-colors duration-150">
                        Masuk sebagai Admin
                    </a>
                </div>
            </div>
        </main>
    @else
        {{-- Sticky Architectural Top Bar (Inspired by Reference) --}}
        <header class="no-print sticky top-0 z-40 bg-[var(--cv-bg)]/95 backdrop-blur-sm border-b border-[var(--cv-border)]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-14 flex items-center justify-between gap-4">
                    <a href="#top" class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ asset('favicon.svg') }}" alt="" class="w-6 h-6 rounded-[6px] shrink-0" aria-hidden="true">
                        <span class="font-medium text-[15px] tracking-[-0.01em] text-[var(--cv-text)] truncate">
                            {{ $profile->kunyah ?: $profile->full_name }}
                        </span>
                    </a>

                    {{-- Desktop Center Nav Links --}}
                    <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6">
                        @php
                            $navItems = [
                                ['id' => 'identitas', 'num' => '01', 'label' => 'Identitas'],
                                ['id' => 'keluarga', 'num' => '02', 'label' => 'Keluarga'],
                                ['id' => 'manhaj', 'num' => '03', 'label' => 'Manhaj & Ibadah'],
                                ['id' => 'visi-kriteria', 'num' => '04', 'label' => 'Visi & Kriteria'],
                                ['id' => 'perantara', 'num' => '05', 'label' => 'Perantara'],
                            ];
                        @endphp
                        @foreach ($navItems as $item)
                            <a
                                href="#{{ $item['id'] }}"
                                data-section-link
                                data-spy-link
                                data-active="false"
                                class="text-[13px] text-[var(--cv-muted)] hover:text-[var(--cv-text)] data-[active=true]:text-[var(--cv-text)] data-[active=true]:font-medium transition-colors duration-150"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="flex items-center gap-2 shrink-0">
                        @if (! $profile->is_published)
                            <span class="hidden sm:inline text-xs px-2.5 py-1 rounded-full bg-[var(--cv-raised)] text-[var(--cv-secondary)] border border-[var(--cv-border)]">
                                Pratinjau
                            </span>
                        @endif
                        <div class="inline-flex items-center gap-1">
                            <a href="#perantara" data-section-link class="inline-flex items-center justify-center h-8 px-3.5 rounded-full bg-[var(--cv-dark)] hover:bg-[#27272A] text-white text-[12px] font-medium transition-colors duration-150">
                                Ajukan Ta'aruf
                            </a>
                            <a href="#perantara" data-section-link aria-label="Menuju bagian perantara" class="hidden sm:inline-flex items-center justify-center w-8 h-8 rounded-full bg-[var(--cv-accent)] hover:bg-[var(--cv-accent-hover)] text-white transition-colors duration-150">
                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Mobile Scrollable Section Bar --}}
                <nav aria-label="Navigasi bagian CV" data-mobile-section-nav class="md:hidden flex items-center gap-1 overflow-x-auto no-scrollbar border-t border-[var(--cv-border)] -mx-4 px-4">
                    @foreach ($navItems as $item)
                        <a
                            href="#{{ $item['id'] }}"
                            data-section-link
                            data-spy-link
                            data-active="false"
                            class="group shrink-0 inline-flex items-center gap-1.5 py-2.5 px-3 text-[13px] text-[var(--cv-muted)] hover:text-[var(--cv-text)] border-b-2 border-transparent data-[active=true]:text-[var(--cv-text)] data-[active=true]:border-[var(--cv-accent)] data-[active=true]:font-medium transition-colors duration-150"
                        >
                            <span class="font-mono text-[11px] text-[var(--cv-muted)] group-data-[active=true]:text-[var(--cv-accent)]">{{ $item['num'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </header>

        <main id="top" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20 sm:pt-8 sm:pb-24 space-y-16 sm:space-y-24">
            @include('public.partials._hero', ['profile' => $profile])

            @include('public.partials._section-identity', ['profile' => $profile])
            @include('public.partials._section-family', ['profile' => $profile])
            @include('public.partials._section-manhaj', ['profile' => $profile])
            @include('public.partials._section-vision', ['profile' => $profile])
            @include('public.partials._section-mediator', ['profile' => $profile])
        </main>

        {{-- Dark Monolith Editorial Footer (Inspired by Reference) --}}
        <footer class="no-print bg-[var(--cv-dark)] text-[#F4F4F5] overflow-hidden mt-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="pt-4 pb-6 border-b border-[var(--cv-border-dark)] overflow-hidden">
                    <p class="font-sans font-medium text-[44px] sm:text-[84px] md:text-[116px] leading-[0.88] tracking-[-0.04em] text-white/95 select-none truncate">
                        {{ $profile->kunyah ?: $profile->full_name }}
                    </p>
                </div>

                <div class="py-12 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                    <div class="md:col-span-5 space-y-4">
                        <p class="inline-flex items-center gap-2 text-[12px] text-[#A1A1AA]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--cv-accent-light)]"></span>
                            <span>Dokumen Ta'aruf Syar'i</span>
                        </p>
                        <p class="text-[20px] sm:text-[22px] leading-[1.3] font-normal text-white max-w-sm">
                            Terbuka untuk proses ta'aruf yang amanah melalui wali dan perantara resmi
                        </p>
                        <div class="pt-1 flex items-center gap-2">
                            <a href="{{ $profile->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center h-9 px-4 rounded-full bg-white text-[var(--cv-dark)] text-[13px] font-medium hover:bg-[#E4E4E7] transition-colors duration-150">
                                Hubungi Perantara
                            </a>
                            <a href="#perantara" data-section-link aria-label="Formulir pengajuan" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[var(--cv-accent)] hover:bg-[var(--cv-accent-light)] text-white transition-colors duration-150">
                                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="md:col-span-3 md:col-start-9 space-y-3 text-[13px]">
                        <p class="text-[#71717A]">Navigasi Bagian</p>
                        <ul class="space-y-2 text-[#D4D4D8]">
                            @foreach ($navItems as $item)
                                <li>
                                    <a href="#{{ $item['id'] }}" data-section-link class="hover:text-white transition-colors duration-150">{{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="py-5 border-t border-[var(--cv-border-dark)] text-[12px] text-[#71717A]">
                    <p>{{ $profile->full_name }}</p>
                </div>
            </div>
        </footer>
    @endif
@endsection
