<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_profiles', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_published')->default(true);
            $table->string('photo_path')->nullable();
            $table->string('photo_visibility', 20)->default('visible'); // visible, blurred, hidden
            $table->string('hero_tagline', 200)->nullable();
            $table->string('ready_status', 60)->default('Siap Menikah');

            // 01. Identitas & Fisik Dasar
            $table->string('full_name', 120);
            $table->string('kunyah', 80)->nullable();
            $table->string('birth_place', 80);
            $table->date('birth_date');
            $table->string('current_city', 100);
            $table->string('origin_city', 100)->nullable();
            $table->string('marital_status', 60)->default('Lajang (Belum Pernah Menikah)');
            $table->unsignedSmallInteger('height_cm')->nullable();
            $table->unsignedSmallInteger('weight_kg')->nullable();
            $table->string('blood_type', 10)->nullable();
            $table->text('health_notes')->nullable();
            $table->string('last_education', 100);
            $table->string('education_institution', 140)->nullable();
            $table->string('occupation', 120);
            $table->string('income_range', 100)->nullable();
            $table->text('housing_readiness')->nullable();

            // 02. Manhaj, Aqidah & Ibadah
            $table->text('manhaj_aqidah');
            $table->text('regular_studies')->nullable();
            $table->text('obligatory_worship');
            $table->text('sunnah_habits')->nullable();
            $table->text('syari_appearance')->nullable();
            $table->text('character_traits')->nullable();
            $table->text('hobbies')->nullable();

            // 03. Latar Belakang Keluarga
            $table->text('father_info')->nullable();
            $table->text('mother_info')->nullable();
            $table->string('sibling_position', 120)->nullable();
            $table->text('family_religious_background')->nullable();
            $table->text('parents_permission_status')->nullable();

            // 04. Visi Pernikahan & Kriteria Pasangan
            $table->text('marriage_vision');
            $table->text('post_marriage_plan')->nullable();
            $table->text('wife_criteria');
            $table->text('flexible_criteria')->nullable();
            $table->text('taaruf_mechanism')->nullable();

            // 05. Wali / Perantara
            $table->string('mediator_name', 120);
            $table->string('mediator_relation', 100);
            $table->string('mediator_whatsapp', 30);
            $table->string('mediator_email', 120)->nullable();
            $table->text('mediator_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_profiles');
    }
};
