@extends('layouts.admin')

@section('title', "Ringkasan — Admin CV Ta'aruf")
@section('page_title', 'Ringkasan')

@section('content')
    {{-- Stat Cards (strictly numbers, label, meta — no sparklines) --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 space-y-2">
            <p class="text-[13px] text-[var(--adm-muted)]">Kelengkapan Profil CV</p>
            <p class="text-[28px] leading-none font-medium font-mono tabular-nums text-[var(--adm-text)]">{{ $completionPercent }}%</p>
            <p class="text-[12px] text-[var(--adm-secondary)]">
                Status: {{ $profile?->is_published ? 'Dipublikasikan' : 'Draft (Pratinjau)' }}
            </p>
        </div>

        <div class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 space-y-2">
            <p class="text-[13px] text-[var(--adm-muted)]">Pengajuan Baru</p>
            <p class="text-[28px] leading-none font-medium font-mono tabular-nums text-[#2F5241]">{{ $stats['new_inquiries'] }}</p>
            <p class="text-[12px] text-[var(--adm-secondary)]">Menunggu peninjauan perantara</p>
        </div>

        <div class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 space-y-2">
            <p class="text-[13px] text-[var(--adm-muted)]">Total Pengajuan Ta'aruf</p>
            <p class="text-[28px] leading-none font-medium font-mono tabular-nums text-[var(--adm-text)]">{{ $stats['total_inquiries'] }}</p>
            <p class="text-[12px] text-[var(--adm-secondary)]">
                {{ $stats['scheduled_inquiries'] }} dijadwalkan nadzor
            </p>
        </div>
    </div>

    {{-- Quick Actions & Recent Inquiries --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] overflow-hidden">
            <div class="px-5 py-4 border-b border-[var(--adm-border)] flex items-center justify-between gap-4">
                <h2 class="text-[15px] font-medium text-[var(--adm-text)]">Pengajuan Ta'aruf Terbaru</h2>
                <a href="{{ route('admin.inquiries.index') }}" class="text-[13px] text-[#2F5241] hover:underline">Lihat semua</a>
            </div>

            @if ($recentInquiries->isEmpty())
                <div class="p-8 text-center text-[14px] text-[var(--adm-muted)]">
                    Belum ada pengajuan ta'aruf yang masuk.
                </div>
            @else
                <div class="divide-y divide-[var(--adm-border)]">
                    @foreach ($recentInquiries as $inquiry)
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-[var(--adm-raised)]/50 transition-colors duration-150">
                            <div class="min-w-0">
                                <p class="text-[14px] font-medium text-[var(--adm-text)] truncate">
                                    {{ $inquiry->candidate_name }}
                                    @if ($inquiry->candidate_city)
                                        <span class="font-normal text-[var(--adm-muted)]">· {{ $inquiry->candidate_city }}</span>
                                    @endif
                                </p>
                                <p class="text-[12px] text-[var(--adm-secondary)] truncate">
                                    Dari {{ $inquiry->sender_name }} ({{ $inquiry->sender_role }})
                                </p>
                            </div>
                            <div class="shrink-0 text-right space-y-0.5">
                                <span class="inline-block text-[12px] font-medium {{ $inquiry->status === 'new' ? 'text-[#2F5241]' : 'text-[var(--adm-muted)]' }}">
                                    {{ $inquiry->status_label }}
                                </span>
                                <p class="text-[11px] font-mono tabular-nums text-[var(--adm-muted)]">
                                    {{ $inquiry->created_at->format('d/m/Y') }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-4 rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 space-y-4 self-start">
            <h2 class="text-[15px] font-medium text-[var(--adm-text)]">Aksi Cepat</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center justify-between h-10 px-3.5 rounded-[8px] bg-[#2F5241] hover:bg-[#244032] text-white text-[14px] font-medium transition-colors duration-150">
                    <span>Perbarui Biodata & Foto</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('cv.show') }}" target="_blank" class="flex items-center justify-between h-10 px-3.5 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] hover:bg-[var(--adm-raised)] text-[var(--adm-text)] text-[14px] transition-colors duration-150">
                    <span>Buka Halaman CV Publik</span>
                    <i data-lucide="external-link" class="w-4 h-4 text-[var(--adm-muted)]"></i>
                </a>
            </div>
        </div>
    </div>
@endsection
