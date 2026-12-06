<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufInquiry;
use App\Models\TaarufProfile;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $profile = TaarufProfile::query()->first();

        $stats = [
            'total_inquiries' => TaarufInquiry::query()->count(),
            'new_inquiries' => TaarufInquiry::query()->where('status', TaarufInquiry::STATUS_NEW)->count(),
            'scheduled_inquiries' => TaarufInquiry::query()->where('status', TaarufInquiry::STATUS_SCHEDULED)->count(),
        ];

        $recentInquiries = TaarufInquiry::query()
            ->latest()
            ->limit(5)
            ->get();

        $completionFields = [
            'full_name', 'birth_date', 'current_city', 'occupation',
            'manhaj_aqidah', 'obligatory_worship', 'marriage_vision',
            'wife_criteria', 'mediator_name', 'mediator_whatsapp',
        ];

        $filledCount = 0;
        if ($profile) {
            foreach ($completionFields as $field) {
                if (filled($profile->{$field})) {
                    $filledCount++;
                }
            }
        }
        $completionPercent = (int) round(($filledCount / count($completionFields)) * 100);

        return view('admin.dashboard', [
            'profile' => $profile,
            'stats' => $stats,
            'recentInquiries' => $recentInquiries,
            'completionPercent' => $completionPercent,
        ]);
    }
}
