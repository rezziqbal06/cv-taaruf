@extends('layouts.admin')

@section('title', "Edit Profil CV — Admin CV Ta'aruf")
@section('page_title', 'Edit Profil CV Ta\'aruf')

@section('content')
    @if ($errors->any())
        <div class="rounded-[10px] border border-[#DC2626]/25 bg-[#DC2626]/8 p-4 text-[13px] text-[#991B1B] space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-4xl">
        @csrf
        @method('PUT')

        {{-- Pengaturan Publikasi & Ringkasan Galeri Foto --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[var(--adm-border)] pb-4">
                <div>
                    <h2 class="text-[16px] font-medium text-[var(--adm-text)]">Publikasi & Pengantar Hero</h2>
                    <p class="text-[13px] text-[var(--adm-muted)]">Pengelolaan unggah dan urutan foto tersedia pada menu khusus Galeri Foto.</p>
                </div>
                <label class="inline-flex items-center gap-2.5 text-[14px] font-medium text-[var(--adm-text)] cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $profile->is_published)) class="w-4 h-4 rounded border-[var(--adm-border)]">
                    <span>Publikasikan Halaman CV</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                <div class="md:col-span-5 rounded-[10px] border border-[var(--adm-border)] bg-[var(--adm-bg)] p-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-12 h-14 rounded-[6px] overflow-hidden bg-[var(--adm-raised)] shrink-0 flex items-center justify-center">
                            @if ($profile->photo_url)
                                <img src="{{ $profile->photo_url }}" alt="Foto utama" class="w-full h-full object-cover">
                            @else
                                <i data-lucide="image" class="w-4 h-4 text-[var(--adm-muted)]"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-[13px] font-medium text-[var(--adm-text)]">{{ $profile->photos->count() }} Foto di Galeri</p>
                            <p class="text-[12px] text-[var(--adm-muted)]">Mode: {{ $profile->photo_visibility }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.photos.index') }}" class="shrink-0 h-8 px-3 inline-flex items-center rounded-[6px] bg-[#111113] hover:bg-[#27272A] text-white text-[12px] font-medium transition-colors duration-150">
                        Kelola Foto
                    </a>
                </div>

                <div class="md:col-span-7 space-y-4">
                    <div class="space-y-1.5">
                        <label for="ready_status" class="block text-[13px] font-medium text-[var(--adm-text)]">Status Kesiapan</label>
                        <input id="ready_status" name="ready_status" type="text" required value="{{ old('ready_status', $profile->ready_status) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                    </div>

                    <div class="space-y-1.5">
                        <label for="hero_tagline" class="block text-[13px] font-medium text-[var(--adm-text)]">Ringkasan Pengantar Hero</label>
                        <textarea id="hero_tagline" name="hero_tagline" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('hero_tagline', $profile->hero_tagline) }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        {{-- 01. Identitas & Kondisi Fisik --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <h2 class="text-[16px] font-medium text-[var(--adm-text)] border-b border-[var(--adm-border)] pb-3">01 · Identitas & Kondisi Fisik</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="full_name" class="block text-[13px] font-medium">Nama Lengkap</label>
                    <input id="full_name" name="full_name" type="text" required value="{{ old('full_name', $profile->full_name) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="kunyah" class="block text-[13px] font-medium">Kunyah (Opsional)</label>
                    <input id="kunyah" name="kunyah" type="text" value="{{ old('kunyah', $profile->kunyah) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="birth_place" class="block text-[13px] font-medium">Tempat Lahir</label>
                    <input id="birth_place" name="birth_place" type="text" required value="{{ old('birth_place', $profile->birth_place) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="birth_date" class="block text-[13px] font-medium">Tanggal Lahir</label>
                    <input id="birth_date" name="birth_date" type="date" required value="{{ old('birth_date', $profile->birth_date?->format('Y-m-d')) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px] font-mono">
                </div>
                <div class="space-y-1.5">
                    <label for="current_city" class="block text-[13px] font-medium">Domisili Saat Ini</label>
                    <input id="current_city" name="current_city" type="text" required value="{{ old('current_city', $profile->current_city) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="origin_city" class="block text-[13px] font-medium">Daerah Asal</label>
                    <input id="origin_city" name="origin_city" type="text" value="{{ old('origin_city', $profile->origin_city) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="marital_status" class="block text-[13px] font-medium">Status Pernikahan</label>
                    <input id="marital_status" name="marital_status" type="text" required value="{{ old('marital_status', $profile->marital_status) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div class="space-y-1.5">
                        <label for="height_cm" class="block text-[13px] font-medium">Tinggi (cm)</label>
                        <input id="height_cm" name="height_cm" type="number" value="{{ old('height_cm', $profile->height_cm) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px] font-mono">
                    </div>
                    <div class="space-y-1.5">
                        <label for="weight_kg" class="block text-[13px] font-medium">Berat (kg)</label>
                        <input id="weight_kg" name="weight_kg" type="number" value="{{ old('weight_kg', $profile->weight_kg) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px] font-mono">
                    </div>
                    <div class="space-y-1.5">
                        <label for="blood_type" class="block text-[13px] font-medium">Gol. Darah</label>
                        <input id="blood_type" name="blood_type" type="text" value="{{ old('blood_type', $profile->blood_type) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="last_education" class="block text-[13px] font-medium">Pendidikan Terakhir</label>
                    <input id="last_education" name="last_education" type="text" required value="{{ old('last_education', $profile->last_education) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="education_institution" class="block text-[13px] font-medium">Institusi Pendidikan</label>
                    <input id="education_institution" name="education_institution" type="text" value="{{ old('education_institution', $profile->education_institution) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="occupation" class="block text-[13px] font-medium">Pekerjaan</label>
                    <input id="occupation" name="occupation" type="text" required value="{{ old('occupation', $profile->occupation) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="income_range" class="block text-[13px] font-medium">Kesiapan Nafkah</label>
                    <input id="income_range" name="income_range" type="text" value="{{ old('income_range', $profile->income_range) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="health_notes" class="block text-[13px] font-medium">Catatan Kesehatan</label>
                    <textarea id="health_notes" name="health_notes" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('health_notes', $profile->health_notes) }}</textarea>
                </div>
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="housing_readiness" class="block text-[13px] font-medium">Kesiapan Tempat Tinggal</label>
                    <textarea id="housing_readiness" name="housing_readiness" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('housing_readiness', $profile->housing_readiness) }}</textarea>
                </div>
            </div>
        </section>

        {{-- 02. Manhaj, Aqidah & Ibadah --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <h2 class="text-[16px] font-medium text-[var(--adm-text)] border-b border-[var(--adm-border)] pb-3">02 · Manhaj, Aqidah & Ibadah</h2>
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label for="manhaj_aqidah" class="block text-[13px] font-medium">Aqidah & Manhaj</label>
                    <textarea id="manhaj_aqidah" name="manhaj_aqidah" rows="3" required class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('manhaj_aqidah', $profile->manhaj_aqidah) }}</textarea>
                </div>
                <div class="space-y-1.5">
                    <label for="regular_studies" class="block text-[13px] font-medium">Kajian Rutin / Majelis Ilmu</label>
                    <textarea id="regular_studies" name="regular_studies" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('regular_studies', $profile->regular_studies) }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="obligatory_worship" class="block text-[13px] font-medium">Ibadah Wajib</label>
                        <textarea id="obligatory_worship" name="obligatory_worship" rows="3" required class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('obligatory_worship', $profile->obligatory_worship) }}</textarea>
                    </div>
                    <div class="space-y-1.5">
                        <label for="sunnah_habits" class="block text-[13px] font-medium">Amalan Sunnah</label>
                        <textarea id="sunnah_habits" name="sunnah_habits" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('sunnah_habits', $profile->sunnah_habits) }}</textarea>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="syari_appearance" class="block text-[13px] font-medium">Penampilan & Adab Harian</label>
                    <textarea id="syari_appearance" name="syari_appearance" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('syari_appearance', $profile->syari_appearance) }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="character_traits" class="block text-[13px] font-medium">Karakter & Muhasabah Diri</label>
                        <textarea id="character_traits" name="character_traits" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('character_traits', $profile->character_traits) }}</textarea>
                    </div>
                    <div class="space-y-1.5">
                        <label for="hobbies" class="block text-[13px] font-medium">Aktivitas & Hobi</label>
                        <textarea id="hobbies" name="hobbies" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('hobbies', $profile->hobbies) }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        {{-- 03. Latar Belakang Keluarga --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <h2 class="text-[16px] font-medium text-[var(--adm-text)] border-b border-[var(--adm-border)] pb-3">03 · Latar Belakang Keluarga</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="father_info" class="block text-[13px] font-medium">Informasi Ayah</label>
                    <textarea id="father_info" name="father_info" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('father_info', $profile->father_info) }}</textarea>
                </div>
                <div class="space-y-1.5">
                    <label for="mother_info" class="block text-[13px] font-medium">Informasi Ibu</label>
                    <textarea id="mother_info" name="mother_info" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('mother_info', $profile->mother_info) }}</textarea>
                </div>
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="sibling_position" class="block text-[13px] font-medium">Urutan dalam Keluarga</label>
                    <input id="sibling_position" name="sibling_position" type="text" value="{{ old('sibling_position', $profile->sibling_position) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="family_religious_background" class="block text-[13px] font-medium">Kondisi Keagamaan Keluarga</label>
                    <textarea id="family_religious_background" name="family_religious_background" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('family_religious_background', $profile->family_religious_background) }}</textarea>
                </div>
                <div class="space-y-1.5">
                    <label for="parents_permission_status" class="block text-[13px] font-medium">Restu Orang Tua</label>
                    <textarea id="parents_permission_status" name="parents_permission_status" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('parents_permission_status', $profile->parents_permission_status) }}</textarea>
                </div>
            </div>
        </section>

        {{-- 04. Visi Pernikahan & Kriteria --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <h2 class="text-[16px] font-medium text-[var(--adm-text)] border-b border-[var(--adm-border)] pb-3">04 · Visi Pernikahan & Kriteria</h2>
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label for="marriage_vision" class="block text-[13px] font-medium">Visi Rumah Tangga</label>
                    <textarea id="marriage_vision" name="marriage_vision" rows="3" required class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('marriage_vision', $profile->marriage_vision) }}</textarea>
                </div>
                <div class="space-y-1.5">
                    <label for="post_marriage_plan" class="block text-[13px] font-medium">Rencana Pasca Menikah</label>
                    <textarea id="post_marriage_plan" name="post_marriage_plan" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('post_marriage_plan', $profile->post_marriage_plan) }}</textarea>
                </div>
                <div class="space-y-1.5">
                    <label for="wife_criteria" class="block text-[13px] font-medium">Kriteria Pasangan yang Diharapkan</label>
                    <textarea id="wife_criteria" name="wife_criteria" rows="4" required class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('wife_criteria', $profile->wife_criteria) }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="flexible_criteria" class="block text-[13px] font-medium">Hal yang Fleksibel</label>
                        <textarea id="flexible_criteria" name="flexible_criteria" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('flexible_criteria', $profile->flexible_criteria) }}</textarea>
                    </div>
                    <div class="space-y-1.5">
                        <label for="taaruf_mechanism" class="block text-[13px] font-medium">Adab & Mekanisme Ta'aruf</label>
                        <textarea id="taaruf_mechanism" name="taaruf_mechanism" rows="3" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('taaruf_mechanism', $profile->taaruf_mechanism) }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        {{-- 05. Wali / Perantara --}}
        <section class="rounded-[12px] border border-[var(--adm-border)] bg-[var(--adm-card)] p-5 sm:p-6 space-y-4">
            <h2 class="text-[16px] font-medium text-[var(--adm-text)] border-b border-[var(--adm-border)] pb-3">05 · Kontak Wali / Perantara</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="mediator_name" class="block text-[13px] font-medium">Nama Perantara</label>
                    <input id="mediator_name" name="mediator_name" type="text" required value="{{ old('mediator_name', $profile->mediator_name) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="mediator_relation" class="block text-[13px] font-medium">Hubungan</label>
                    <input id="mediator_relation" name="mediator_relation" type="text" required value="{{ old('mediator_relation', $profile->mediator_relation) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="space-y-1.5">
                    <label for="mediator_whatsapp" class="block text-[13px] font-medium">Nomor WhatsApp</label>
                    <input id="mediator_whatsapp" name="mediator_whatsapp" type="text" required value="{{ old('mediator_whatsapp', $profile->mediator_whatsapp) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px] font-mono">
                </div>
                <div class="space-y-1.5">
                    <label for="mediator_email" class="block text-[13px] font-medium">Email Perantara (Opsional)</label>
                    <input id="mediator_email" name="mediator_email" type="email" value="{{ old('mediator_email', $profile->mediator_email) }}" class="w-full h-10 px-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">
                </div>
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="mediator_notes" class="block text-[13px] font-medium">Catatan untuk Pengaju</label>
                    <textarea id="mediator_notes" name="mediator_notes" rows="2" class="w-full p-3 rounded-[8px] border border-[var(--adm-border)] bg-[var(--adm-bg)] text-[14px]">{{ old('mediator_notes', $profile->mediator_notes) }}</textarea>
                </div>
            </div>
        </section>

        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" data-profile-submit class="h-10 px-5 rounded-[8px] bg-[#2F5241] hover:bg-[#244032] text-white text-[14px] font-medium transition-colors duration-150 cursor-pointer disabled:opacity-60">
                Simpan Perubahan Profil
            </button>
        </div>
    </form>
@endsection
