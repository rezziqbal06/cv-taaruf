@extends('layouts.admin')

@section('title', "Detail Pengajuan — Admin CV Ta'aruf")
@section('page_title', 'Detail Pengajuan Ta\'aruf')

@section('content')
    <div class="max-w-3xl space-y-6">
        <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-1.5 text-[13px] text-[var(--adm-muted)] hover:text-[var(--adm-text)]">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke daftar pengajuan</span>
        </a>

        <div class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[var(--adm-border)] pb-4">
                <div>
                    <h2 class="text-[18px] font-medium text-[var(--adm-text)]">{{ $inquiry->candidate_name }}</h2>
                    <p class="text-[13px] text-[var(--adm-muted)]">
                        Diajukan oleh {{ $inquiry->sender_name }} ({{ $inquiry->sender_role }}) · {{ $inquiry->created_at->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>
                <a href="{{ $inquiry->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 h-9 px-3.5 rounded-[8px] bg-[#2F5241] hover:bg-[#244032] text-white text-[13px] font-medium">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Hubungi WhatsApp</span>
                </a>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-[14px]">
                <div>
                    <dt class="text-[12px] text-[var(--adm-muted)]">Usia Akhwat</dt>
                    <dd class="mt-0.5 font-mono tabular-nums">{{ $inquiry->candidate_age ? "{$inquiry->candidate_age} tahun" : '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] text-[var(--adm-muted)]">Domisili</dt>
                    <dd class="mt-0.5">{{ $inquiry->candidate_city ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] text-[var(--adm-muted)]">WhatsApp Wali/Perantara</dt>
                    <dd class="mt-0.5 font-mono tabular-nums">{{ $inquiry->whatsapp_number }}</dd>
                </div>
            </dl>

            @if ($inquiry->cv_link)
                <div class="text-[14px]">
                    <span class="block text-[12px] text-[var(--adm-muted)]">Tautan CV Akhwat</span>
                    <a href="{{ $inquiry->cv_link }}" target="_blank" rel="noopener noreferrer" class="text-[#2F5241] hover:underline break-all">
                        {{ $inquiry->cv_link }}
                    </a>
                </div>
            @endif

            <div class="space-y-1.5 border-t border-[var(--adm-border)] pt-4">
                <h3 class="text-[12px] text-[var(--adm-muted)]">Pesan Pengantar</h3>
                <p class="text-[14px] leading-relaxed text-[var(--adm-text)] whitespace-pre-line">{{ $inquiry->message }}</p>
            </div>
        </div>

        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            @csrf
            @method('PATCH')

            <h3 class="text-[15px] font-medium text-[var(--adm-text)]">Tindak Lanjut Perantara</h3>

            <div class="space-y-1.5">
                <label for="status" class="block text-[13px] font-medium">Status</label>
                <select id="status" name="status" class="w-full sm:w-64 h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                    @foreach ($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected($inquiry->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="admin_notes" class="block text-[13px] font-medium">Catatan Internal</label>
                <textarea id="admin_notes" name="admin_notes" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-2">
                <button type="submit" class="h-10 px-4 rounded-[8px] bg-[#2F5241] hover:bg-[#244032] text-white text-[14px] font-medium cursor-pointer">
                    Simpan Status
                </button>
            </div>
        </form>

        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Hapus pengajuan ta\'aruf ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-[13px] text-[#DC2626] hover:underline cursor-pointer">
                Hapus pengajuan ini
            </button>
        </form>
    </div>
@endsection
