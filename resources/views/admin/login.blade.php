<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — CV Ta'aruf</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('favicon.png') }}">
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[var(--adm-bg)] text-[var(--adm-text)] font-sans antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-sm rounded-[14px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-6 sm:p-8 space-y-6">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2 text-[13px] text-[#2F5241] font-medium">
                    <span class="w-2 h-2 rounded-full bg-[#2F5241]"></span>
                    <span>Panel Pengelola</span>
                </div>
                <h1 class="text-[22px] font-medium text-[var(--adm-text)]">Masuk Admin CV Ta'aruf</h1>
                <p class="text-[13px] text-[var(--adm-muted)]">
                    Kelola biodata, unggah foto terkompresi, dan tinjau pengajuan masuk.
                </p>
            </div>

            @if ($errors->any())
                <div class="rounded-[8px] border border-[#DC2626]/25 bg-[#DC2626]/8 p-3 text-[13px] text-[#991B1B]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="email" class="block text-[13px] font-medium text-[var(--adm-text)]">Email</label>
                    <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="admin@cvtaaruf.local" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px] focus:outline-none focus:border-[#2F5241]">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-[13px] font-medium text-[var(--adm-text)]">Kata Sandi</label>
                    <input id="password" name="password" type="password" required class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px] focus:outline-none focus:border-[#2F5241]">
                </div>

                <label class="flex items-center gap-2 text-[13px] text-[var(--adm-secondary)] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-[var(--adm-border)] text-[#2F5241]">
                    <span>Ingat sesi masuk</span>
                </label>

                <button type="submit" class="w-full h-10 rounded-[8px] bg-[#2F5241] hover:bg-[#244032] text-white text-[14px] font-medium transition-colors duration-150 cursor-pointer">
                    Masuk
                </button>
            </form>

            <div class="pt-2 border-t border-[var(--adm-border)] text-center">
                <a href="{{ route('cv.show') }}" class="text-[13px] text-[var(--adm-muted)] hover:text-[var(--adm-text)] transition-colors duration-150">
                    Kembali ke halaman CV publik
                </a>
            </div>
        </div>
    </main>
</body>
</html>
