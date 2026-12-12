<?php

namespace Tests\Feature;

use App\Http\Requests\StoreTaarufInquiryRequest;
use App\Models\TaarufInquiry;
use App\Models\TaarufProfile;
use App\Models\TaarufProfilePhoto;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicCvTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_cv_page_renders_published_profile(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('cv.show'));

        $response->assertStatus(200);
        $response->assertSee('Rezza Muhammad Iqbal');
        $response->assertSee('Identitas & Kondisi Fisik', false);
        $response->assertSee('Manhaj, Aqidah & Ibadah', false);
        $response->assertSee('Kontak Perantara & Tanya Jawab', false);
    }

    public function test_public_cv_response_includes_security_and_privacy_headers(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('cv.show'));

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-[A-Za-z0-9+\/=]+'/", $csp);

        $response->assertSee('<meta name="robots" content="noindex, nofollow, noarchive">', false);
        $response->assertDontSee('window.addEventListener(\'DOMContentLoaded\'', false);
    }

    public function test_unpublished_cv_is_hidden_from_guests_without_exposing_admin_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        TaarufProfile::query()->first()->update(['is_published' => false]);

        $response = $this->get(route('cv.show'));

        $response->assertStatus(200);
        $response->assertSee('Halaman CV belum dipublikasikan');
        $response->assertDontSee('Rezza Muhammad Iqbal');
        $response->assertDontSee(route('admin.login'), false);
    }

    public function test_visitor_can_submit_taaruf_inquiry(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload());

        $response->assertRedirect(route('cv.show').'#perantara');
        $response->assertSessionHas('inquiry_success');
        $response->assertSessionHas('inquiry_whatsapp_url', function ($url) {
            return is_string($url)
                && str_contains($url, 'https://wa.me/6285220103877?text=')
                && str_contains($url, 'Aisyah');
        });

        $this->assertDatabaseHas('taaruf_inquiries', [
            'sender_name' => 'Bapak Hasan',
            'candidate_name' => 'Aisyah',
            'status' => TaarufInquiry::STATUS_NEW,
        ]);
    }

    public function test_taaruf_inquiry_validates_required_fields(): void
    {
        $response = $this->post(route('cv.inquiry.store'), []);

        $response->assertSessionHasErrors([
            'sender_name',
            'sender_role',
            'candidate_name',
            'whatsapp_number',
            'message',
        ]);
    }

    public function test_taaruf_inquiry_rejects_honeypot_and_invalid_anti_bot_tokens(): void
    {
        $this->seed(DatabaseSeeder::class);

        $honeypotResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            'website_url' => 'https://spam.example.com',
        ]));
        $honeypotResponse->assertSessionHasErrors(['website_url']);

        $tooFastResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            '_inquiry_ts' => StoreTaarufInquiryRequest::issueFormToken(time()),
        ]));
        $tooFastResponse->assertSessionHasErrors(['_inquiry_ts']);

        $tamperedResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            '_inquiry_ts' => (time() - 10).'.invalid-signature',
        ]));
        $tamperedResponse->assertSessionHasErrors(['_inquiry_ts']);

        $this->assertDatabaseCount('taaruf_inquiries', 0);
    }

    public function test_taaruf_inquiry_rejects_unsafe_cv_links(): void
    {
        $this->seed(DatabaseSeeder::class);

        $jsLinkResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            'cv_link' => 'javascript:alert(1)',
        ]));
        $jsLinkResponse->assertSessionHasErrors(['cv_link']);

        $ftpLinkResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            'cv_link' => 'ftp://example.com/cv.pdf',
        ]));
        $ftpLinkResponse->assertSessionHasErrors(['cv_link']);
    }

    public function test_taaruf_inquiry_rejects_invalid_whatsapp_numbers(): void
    {
        $this->seed(DatabaseSeeder::class);

        $badPhoneResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            'whatsapp_number' => 'not-a-phone!',
        ]));
        $badPhoneResponse->assertSessionHasErrors(['whatsapp_number']);

        $shortPhoneResponse = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload([
            'whatsapp_number' => '08123',
        ]));
        $shortPhoneResponse->assertSessionHasErrors(['whatsapp_number']);
    }

    public function test_taaruf_inquiry_is_blocked_when_profile_is_unpublished(): void
    {
        $this->seed(DatabaseSeeder::class);
        TaarufProfile::query()->first()->update(['is_published' => false]);

        $response = $this->post(route('cv.inquiry.store'), $this->validInquiryPayload());

        $response->assertForbidden();
        $this->assertDatabaseCount('taaruf_inquiries', 0);
    }

    public function test_taaruf_inquiry_is_rate_limited(): void
    {
        $this->seed(DatabaseSeeder::class);

        for ($i = 0; $i < 3; $i++) {
            $this->post(route('cv.inquiry.store'), $this->validInquiryPayload())
                ->assertRedirect(route('cv.show').'#perantara');
        }

        $this->post(route('cv.inquiry.store'), $this->validInquiryPayload())
            ->assertStatus(429);
    }

    public function test_admin_login_is_rate_limited(): void
    {
        $this->seed(DatabaseSeeder::class);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.submit'), [
                'email' => 'admin@cvtaaruf.local',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors(['email']);
        }

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@cvtaaruf.local',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_public_photo_endpoint_enforces_visibility_and_server_side_blur(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->first();
        $profile = TaarufProfile::query()->first();

        $file = UploadedFile::fake()->image('profil.jpg', 200, 250);
        $path = $file->store('photos', 'public');
        $originalBytes = Storage::disk('public')->get($path);

        $photo = TaarufProfilePhoto::create([
            'taaruf_profile_id' => $profile->id,
            'path' => $path,
            'is_primary' => true,
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        // Visible mode: guest receives original photo with nosniff header
        $profile->update(['photo_visibility' => 'visible']);
        $visibleRes = $this->get(route('cv.photo.show', $photo));
        $visibleRes->assertOk();
        $visibleRes->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame($originalBytes, $visibleRes->getContent());

        // Blurred mode: guest receives server-blurred JPEG (different bytes), admin receives original
        $profile->update(['photo_visibility' => 'blurred']);
        $blurredRes = $this->get(route('cv.photo.show', $photo));
        $blurredRes->assertOk();
        $blurredRes->assertHeader('Content-Type', 'image/jpeg');
        $this->assertNotSame($originalBytes, $blurredRes->getContent());

        $adminBlurredRes = $this->actingAs($admin)->get(route('cv.photo.show', $photo));
        $adminBlurredRes->assertOk();
        $this->assertSame($originalBytes, $adminBlurredRes->getContent());

        // Hidden mode: guest gets 404, admin still gets 200
        $profile->update(['photo_visibility' => 'hidden']);
        $this->app['auth']->forgetGuards();
        $this->get(route('cv.photo.show', $photo))->assertNotFound();
        $this->actingAs($admin)->get(route('cv.photo.show', $photo))->assertOk();

        // Unpublished profile: guest gets 404
        $profile->update(['photo_visibility' => 'visible', 'is_published' => false]);
        $this->app['auth']->forgetGuards();
        $this->get(route('cv.photo.show', $photo))->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validInquiryPayload(array $overrides = []): array
    {
        return array_merge([
            '_inquiry_ts' => StoreTaarufInquiryRequest::issueFormToken(time() - 5),
            'website_url' => '',
            'sender_name' => 'Bapak Hasan',
            'sender_role' => 'Wali / Orang Tua',
            'candidate_name' => 'Aisyah',
            'candidate_age' => 23,
            'candidate_city' => 'Bandung',
            'whatsapp_number' => '081312345678',
            'cv_link' => 'https://example.com/cv-aisyah',
            'message' => 'Assalamu\'alaikum, kami bermaksud mengajukan ta\'aruf untuk putri kami.',
        ], $overrides);
    }
}
