<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaarufInquiry extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'sender_name',
        'sender_role',
        'candidate_name',
        'candidate_age',
        'candidate_city',
        'whatsapp_number',
        'cv_link',
        'message',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'candidate_age' => 'integer',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_NEW => 'Baru Masuk',
            self::STATUS_REVIEWED => 'Sedang Ditinjau',
            self::STATUS_SCHEDULED => 'Jadwal Nadzor',
            self::STATUS_CLOSED => 'Selesai / Ditutup',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', $this->whatsapp_number ?? '');
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return "https://wa.me/{$digits}";
    }
}
