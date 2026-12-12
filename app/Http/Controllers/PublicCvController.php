<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaarufInquiryRequest;
use App\Models\TaarufInquiry;
use App\Models\TaarufProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicCvController extends Controller
{
    public function show(): View
    {
        $profile = TaarufProfile::query()->with('photos')->first();

        return view('public.cv', [
            'profile' => $profile,
        ]);
    }

    public function storeInquiry(StoreTaarufInquiryRequest $request): RedirectResponse
    {
        $profile = TaarufProfile::query()->first();

        if ($profile && ! $profile->is_published) {
            abort(403, 'Halaman CV sedang tidak dipublikasikan.');
        }

        $validated = $request->safe()->only([
            'sender_name',
            'sender_role',
            'candidate_name',
            'candidate_age',
            'candidate_city',
            'whatsapp_number',
            'cv_link',
            'message',
        ]);

        $inquiry = TaarufInquiry::create($validated);

        $whatsappUrl = null;
        if ($profile && filled($profile->mediator_whatsapp)) {
            $digits = preg_replace('/\D+/', '', $profile->mediator_whatsapp) ?? '';
            if (str_starts_with($digits, '0')) {
                $digits = '62'.substr($digits, 1);
            }

            if (strlen($digits) >= 8) {
                $lines = array_filter([
                    "Assalamu'alaikum warahmatullahi wabarakatuh.",
                    "Kepada {$profile->mediator_name} selaku perantara CV Ta'aruf {$profile->full_name}.",
                    '',
                    "Nama Pengaju: {$inquiry->sender_name} ({$inquiry->sender_role})",
                    "Nama/Inisial Akhwat: {$inquiry->candidate_name}",
                    $inquiry->candidate_age ? "Usia: {$inquiry->candidate_age} tahun" : null,
                    $inquiry->candidate_city ? "Domisili: {$inquiry->candidate_city}" : null,
                    "WhatsApp Pengaju: {$inquiry->whatsapp_number}",
                    $inquiry->cv_link ? "Tautan CV: {$inquiry->cv_link}" : null,
                    '',
                    "Pesan Pengantar:\n{$inquiry->message}",
                ], fn (?string $line): bool => $line !== null);

                $whatsappUrl = "https://wa.me/{$digits}?text=".rawurlencode(implode("\n", $lines));
            }
        }

        return redirect()
            ->to(route('cv.show').'#perantara')
            ->with('inquiry_success', 'Jazakumullahu khairan. Pengajuan ta\'aruf telah tercatat dan siap diteruskan ke WhatsApp perantara.')
            ->with('inquiry_whatsapp_url', $whatsappUrl);
    }
}
