<?php

namespace App\Http\Controllers;

use App\Models\TaarufInquiry;
use App\Models\TaarufProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function storeInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_role' => ['required', 'string', 'in:Wali / Orang Tua,Perantara / Ustadz,Pihak Keluarga'],
            'candidate_name' => ['required', 'string', 'max:120'],
            'candidate_age' => ['nullable', 'integer', 'min:17', 'max:65'],
            'candidate_city' => ['nullable', 'string', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'cv_link' => ['nullable', 'url', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'sender_name.required' => 'Nama pengaju atau wali wajib diisi.',
            'sender_role.required' => 'Peran pengaju wajib dipilih.',
            'candidate_name.required' => 'Nama atau inisial akhwat wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp perantara/wali wajib diisi.',
            'cv_link.url' => 'Tautan CV harus berupa URL yang valid (contoh: https://...).',
            'message.required' => 'Pesan pengantar ta\'aruf wajib diisi.',
            'message.min' => 'Pesan pengantar minimal 10 karakter.',
        ]);

        $inquiry = TaarufInquiry::create($validated);
        $profile = TaarufProfile::query()->first();

        $whatsappUrl = null;
        if ($profile && filled($profile->mediator_whatsapp)) {
            $digits = preg_replace('/\D+/', '', $profile->mediator_whatsapp);
            if (str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            }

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
            ], fn ($line) => $line !== null);

            $whatsappUrl = "https://wa.me/{$digits}?text=" . rawurlencode(implode("\n", $lines));
        }

        return redirect()
            ->to(route('cv.show') . '#perantara')
            ->with('inquiry_success', 'Jazakumullahu khairan. Pengajuan ta\'aruf telah tercatat dan siap diteruskan ke WhatsApp perantara.')
            ->with('inquiry_whatsapp_url', $whatsappUrl);
    }
}
