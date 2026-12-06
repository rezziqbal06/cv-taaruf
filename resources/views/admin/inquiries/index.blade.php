@extends('layouts.admin')

@section('title', "Pengajuan Masuk — Admin CV Ta'aruf")
@section('page_title', 'Pengajuan Ta\'aruf Masuk')

@section('content')
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.inquiries.index') }}" class="h-8 px-3 inline-flex items-center rounded-[8px] text-[13px] border {{ $activeStatus === '' ? 'bg-[#2F5241] text-white border-[#2F5241]' : 'bg-[var(--adm-card)] text-[var(--adm-secondary)] border-[var(--adm-border)]' }}">
            Semua
        </a>
        @foreach ($statusLabels as $key => $label)
            <a href="{{ route('admin.inquiries.index', ['status' => $key]) }}" class="h-8 px-3 inline-flex items-center rounded-[8px] text-[13px] border {{ $activeStatus === $key ? 'bg-[#2F5241] text-white border-[#2F5241]' : 'bg-[var(--adm-card)] text-[var(--adm-secondary)] border-[var(--adm-border)]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] overflow-hidden">
        @if ($inquiries->isEmpty())
            <div class="p-10 text-center text-[14px] text-[var(--adm-muted)]">
                Tidak ada pengajuan ta'aruf pada kategori ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[var(--adm-border)] text-[12px] text-[var(--adm-muted)] bg-[var(--adm-bg)]">
                            <th class="py-3 px-4 font-medium">Kandidat</th>
                            <th class="py-3 px-4 font-medium">Pengaju / Wali</th>
                            <th class="py-3 px-4 font-medium">WhatsApp</th>
                            <th class="py-3 px-4 font-medium">Status</th>
                            <th class="py-3 px-4 font-medium text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--adm-border)] text-[14px]">
                        @foreach ($inquiries as $inquiry)
                            <tr class="hover:bg-[var(--adm-raised)]/40 transition-colors duration-150">
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-medium text-[var(--adm-text)] hover:text-[#2F5241]">
                                        {{ $inquiry->candidate_name }}
                                    </a>
                                    <div class="text-[12px] text-[var(--adm-muted)]">
                                        {{ $inquiry->candidate_age ? "{$inquiry->candidate_age} th" : '-' }} · {{ $inquiry->candidate_city ?: '-' }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-[var(--adm-text)]">{{ $inquiry->sender_name }}</div>
                                    <div class="text-[12px] text-[var(--adm-muted)]">{{ $inquiry->sender_role }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-mono tabular-nums text-[13px] text-[var(--adm-secondary)]">
                                    {{ $inquiry->whatsapp_number }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block text-[12px] font-medium {{ $inquiry->status === 'new' ? 'text-[#2F5241]' : 'text-[var(--adm-secondary)]' }}">
                                        {{ $inquiry->status_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono tabular-nums text-[12px] text-[var(--adm-muted)]">
                                    {{ $inquiry->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($inquiries->hasPages())
                <div class="px-4 py-3 border-t border-[var(--adm-border)]">
                    {{ $inquiries->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
