<?php

namespace Database\Seeders;

use App\Models\TaarufProfile;
use Illuminate\Database\Seeder;

class TaarufSeeder extends Seeder
{
    public function run(): void
    {
        TaarufProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'is_published' => true,
                'photo_path' => null,
                'photo_visibility' => 'visible',
                'hero_tagline' => "Bismillah. Dokumen biodata ta'aruf ikhwan bermanahaj sunnah sebagai ikhtiar menjaga kehormatan menuju pernikahan yang sakinah, mawaddah, wa rahmah.",
                'ready_status' => 'Siap Menikah',
                'full_name' => 'Rezza Muhammad Iqbal',
                'kunyah' => null,
                'birth_place' => 'Bandung',
                'birth_date' => '1998-03-04',
                'current_city' => 'Kabupaten Bandung',
                'origin_city' => 'Bandung, Jawa Barat',
                'marital_status' => 'Lajang (Belum Pernah Menikah)',
                'height_cm' => 169,
                'weight_kg' => 53,
                'blood_type' => 'O',
                'health_notes' => 'Sehat jasmani, tidak memiliki riwayat penyakit kronis, tidak merokok & vape.',
                'last_education' => 'S1 Sistem Informasi',
                'education_institution' => 'Universitas Terbuka',
                'occupation' => 'Software Engineer (Full-time)',
                'income_range' => 'Alhamdulillah mencukupi untuk menafkahi keluarga kecil (detail disampaikan melalui perantara)',
                'housing_readiness' => 'Siap. Berdomisili Soreang, Kabupaten Bandung.',
                'manhaj_aqidah' => "Berpegang pada Al-Qur'an dan As-Sunnah sesuai pemahaman Para Ulama (Ahlus Sunnah wal Jama'ah).",
                'regular_studies' => "Rutin menghadiri kajian ilmiah di Majelis Syubbaanul U'luum yang bermanhaj Ahlus Sunnah wal Jama'ah di Kabupaten Bandung dan menjadi aktivis di dalamnya.",
                'obligatory_worship' => 'Menjaga shalat lima waktu berjamaah di masjid.',
                'sunnah_habits' => null,
                'syari_appearance' => null,
                'character_traits' => 'Berusaha menjaga prinsip, terbiasa hidup terjadwal dan bertanggung jawab. Kekurangan yang terus diperbaiki: Terkadang overthinking',
                'hobbies' => 'Hiking',
                'father_info' => 'Ikin Lesmana',
                'mother_info' => 'Riska Oktavia Lurina — Seorang Guru, Single Parent, dan hidup bersama kedua anaknya',
                'sibling_position' => 'Anak pertama dari 2 bersaudara (1 adik perempuan)',
                'family_religious_background' => "Keluarga Muslim yang menjaga shalat dan mendukung penuh proses ta'aruf secara syar'i.",
                'parents_permission_status' => 'Kedua orang tua telah mengetahui, merestui, dan siap mendampingi proses khitbah hingga walimah.',
                'marriage_vision' => "Membangun rumah tangga yang bertumpu pada ketaatan kepada Allah dan Rasul-Nya, saling menasihati dalam kebaikan, serta mendidik generasi shalih di atas sunnah.",
                'post_marriage_plan' => 'Setelah menikah berencana tinggal mandiri, mengutamakan istri fokus pada urusan rumah tangga dan pendidikan anak (terbuka berdiskusi jika ada aktivitas produktif dari rumah yang sesuai syariat).',
                'wife_criteria' => "Tidak perlu muluk-muluk:\n1. Siap belajar agama bersama\n2. Membantu suami dalam menegakan agama",
                'flexible_criteria' => "Tidak membatasi asal suku atau tingkat pendidikan formal tertentu, selama memiliki kesamaan visi agama dan kesediaan belajar.",
                'taaruf_mechanism' => null,
                'mediator_name' => 'Ustadz Ruslan Gunawan',
                'mediator_relation' => 'Guru Agama',
                'mediator_whatsapp' => '085220103877',
                'mediator_email' => null,
                'mediator_notes' => 'Mohon sertakan biodata singkat pihak akhwat. InsyaAllah seluruh data dijaga amanahnya.',
            ]
        );
    }
}
