<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taaruf_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name', 120);
            $table->string('sender_role', 60); // Wali / Orang Tua, Perantara / Ustadz, Pihak Keluarga
            $table->string('candidate_name', 120);
            $table->unsignedTinyInteger('candidate_age')->nullable();
            $table->string('candidate_city', 100)->nullable();
            $table->string('whatsapp_number', 30);
            $table->string('cv_link', 255)->nullable();
            $table->text('message');
            $table->string('status', 30)->default('new'); // new, reviewed, scheduled, closed
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taaruf_inquiries');
    }
};
