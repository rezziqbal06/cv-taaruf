<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class TaarufProfile extends Model
{
    protected $fillable = [
        'is_published',
        'photo_path',
        'photo_visibility',
        'hero_tagline',
        'ready_status',
        'full_name',
        'kunyah',
        'birth_place',
        'birth_date',
        'current_city',
        'origin_city',
        'marital_status',
        'height_cm',
        'weight_kg',
        'blood_type',
        'health_notes',
        'last_education',
        'education_institution',
        'occupation',
        'income_range',
        'housing_readiness',
        'manhaj_aqidah',
        'regular_studies',
        'obligatory_worship',
        'sunnah_habits',
        'syari_appearance',
        'character_traits',
        'hobbies',
        'father_info',
        'mother_info',
        'sibling_position',
        'family_religious_background',
        'parents_permission_status',
        'marriage_vision',
        'post_marriage_plan',
        'wife_criteria',
        'flexible_criteria',
        'taaruf_mechanism',
        'mediator_name',
        'mediator_relation',
        'mediator_whatsapp',
        'mediator_email',
        'mediator_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'birth_date' => 'date',
            'height_cm' => 'integer',
            'weight_kg' => 'integer',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(TaarufProfilePhoto::class, 'taaruf_profile_id')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        $primary = $this->relationLoaded('photos')
            ? $this->photos->first()
            : $this->photos()->first();

        if ($primary) {
            return $primary->url;
        }

        if (! $this->photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->photo_path);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', $this->mediator_whatsapp ?? '');
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $text = rawurlencode(
            "Assalamu'alaikum warahmatullahi wabarakatuh. Saya menghubungi {$this->mediator_name} selaku perantara terkait CV Ta'aruf {$this->full_name}."
        );

        return "https://wa.me/{$digits}?text={$text}";
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->full_name));
        $first = mb_substr($parts[0] ?? 'A', 0, 1);
        $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';

        return mb_strtoupper($first . $second);
    }
}
