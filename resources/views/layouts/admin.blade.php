<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Admin — CV Ta'aruf")</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}">
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[var(--adm-bg)] text-[var(--adm-text)] font-sans antialiased">
    <div class="min-h-screen flex max-w-[1440px] mx-auto">
        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex lg:w-[248px] lg:shrink-0 lg:flex-col border-r border-[var(--adm-border)] bg-[var(--adm-card)]">
            <div class="h-14 px-5 flex items-center justify-between border-b border-[var(--adm-border)]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-medium text-[15px] text-[var(--adm-text)]">
                    <span class="w-2 h-2 rounded-full bg-[#2F5241]" aria-hidden="true"></span>
                    <span>Admin Ta'aruf</span>
                </a>
            </div>

            <nav class="flex-1 p-3 space-y-1">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Ringkasan'],
                        ['route' => 'admin.profile.edit', 'match' => 'admin.profile.*', 'icon' => 'file-text', 'label' => 'Edit Profil CV'],
                        ['route' => 'admin.photos.index', 'match' => 'admin.photos.*', 'icon' => 'image', 'label' => 'Galeri Foto'],
                        ['route' => 'admin.inquiries.index', 'match' => 'admin.inquiries.*', 'icon' => 'inbox', 'label' => 'Pengajuan Masuk'],
                        ['route' => 'admin.account.edit', 'match' => 'admin.account.*', 'icon' => 'settings', 'label' => 'Pengaturan Akun'],
                    ];
                @endphp

                @foreach ($links as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-2.5 h-9 px-3 rounded-[8px] text-[14px] transition-colors duration-150 {{ $active ? 'bg-[var(--adm-raised)] text-[var(--adm-text)] font-medium' : 'text-[var(--adm-secondary)] hover:bg-[var(--adm-raised)]/60 hover:text-[var(--adm-text)]' }}"
                    >
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 {{ $active ? 'text-[#2F5241]' : 'text-[var(--adm-muted)]' }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-3 border-t border-[var(--adm-border)] space-y-1">
                <a href="{{ route('cv.show') }}" target="_blank" class="flex items-center gap-2.5 h-9 px-3 rounded-[8px] text-[14px] text-[var(--adm-secondary)] hover:bg-[var(--adm-raised)]/60 hover:text-[var(--adm-text)] transition-colors duration-150">
                    <i data-lucide="external-link" class="w-4 h-4 text-[var(--adm-muted)]"></i>
                    <span>Lihat Halaman CV</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 h-9 px-3 rounded-[8px] text-[14px] text-[var(--adm-secondary)] hover:bg-[var(--adm-raised)]/60 hover:text-[#DC2626] transition-colors duration-150 cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4 text-[var(--adm-muted)]"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Drawer --}}
        <div id="admin-mobile-drawer" class="hidden fixed inset-0 z-50 bg-black/30 lg:hidden">
            <div class="w-[260px] h-full bg-[var(--adm-card)] border-r border-[var(--adm-border)] flex flex-col">
                <div class="h-14 px-4 flex items-center justify-between border-b border-[var(--adm-border)]">
                    <span class="font-medium text-[15px]">Admin Ta'aruf</span>
                    <button type="button" data-admin-drawer-close class="w-8 h-8 flex items-center justify-center rounded-[8px] hover:bg-[var(--adm-raised)] text-[var(--adm-muted)] cursor-pointer">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <nav class="flex-1 p-3 space-y-1">
                    @foreach ($links as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center gap-2.5 h-10 px-3 rounded-[8px] text-[14px] {{ $active ? 'bg-[var(--adm-raised)] text-[var(--adm-text)] font-medium' : 'text-[var(--adm-secondary)]' }}"
                        >
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 {{ $active ? 'text-[#2F5241]' : 'text-[var(--adm-muted)]' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="p-3 border-t border-[var(--adm-border)] space-y-1">
                    <a href="{{ route('cv.show') }}" target="_blank" class="flex items-center gap-2.5 h-10 px-3 rounded-[8px] text-[14px] text-[var(--adm-secondary)]">
                        <i data-lucide="external-link" class="w-4 h-4 text-[var(--adm-muted)]"></i>
                        <span>Lihat Halaman CV</span>
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 h-10 px-3 rounded-[8px] text-[14px] text-[#DC2626] cursor-pointer">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-14 px-4 sm:px-6 lg:px-8 border-b border-[var(--adm-border)] bg-[var(--adm-card)] flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-admin-drawer-toggle class="lg:hidden w-9 h-9 -ml-1 flex items-center justify-center rounded-[8px] border border-[var(--adm-border)] text-[var(--adm-secondary)] cursor-pointer" aria-label="Buka menu">
                        <i data-lucide="menu" class="w-4 h-4"></i>
                    </button>
                    <h1 class="text-[15px] font-medium text-[var(--adm-text)] truncate">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('cv.show') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 h-8 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-card)] hover:bg-[var(--adm-raised)] text-[13px] text-[var(--adm-text)] transition-colors duration-150">
                        <i data-lucide="external-link" class="w-3.5 h-3.5 text-[var(--adm-muted)]"></i>
                        <span>Pratinjau CV</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if (session('status'))
                    <div class="rounded-[10px] border border-[#16A34A]/25 bg-[#16A34A]/8 px-4 py-3 text-[14px] text-[#166534]">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
