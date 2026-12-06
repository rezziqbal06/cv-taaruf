<?php

namespace Tests\Feature;

use App\Models\TaarufInquiry;
use App\Models\TaarufProfile;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_unpublished_cv_is_hidden_from_guests(): void
    {
        $this->seed(DatabaseSeeder::class);
        TaarufProfile::query()->first()->update(['is_published' => false]);

        $response = $this->get(route('cv.show'));

        $response->assertStatus(200);
        $response->assertSee('Halaman CV belum dipublikasikan');
        $response->assertDontSee('Rezza Muhammad Iqbal');
    }

    public function test_visitor_can_submit_taaruf_inquiry(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('cv.inquiry.store'), [
            'sender_name' => 'Bapak Hasan',
            'sender_role' => 'Wali / Orang Tua',
            'candidate_name' => 'Aisyah',
            'candidate_age' => 23,
            'candidate_city' => 'Bandung',
            'whatsapp_number' => '081312345678',
            'cv_link' => 'https://example.com/cv-aisyah',
            'message' => 'Assalamu\'alaikum, kami bermaksud mengajukan ta\'aruf untuk putri kami.',
        ]);

        $response->assertRedirect(route('cv.show') . '#perantara');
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
}
