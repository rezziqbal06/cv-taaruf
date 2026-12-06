<?php

namespace Tests\Feature;

use App\Models\TaarufInquiry;
use App\Models\TaarufProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@cvtaaruf.local',
            'password' => 'bismillah123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_can_update_profile_and_upload_compressed_photo(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->first();
        $profile = TaarufProfile::query()->first();

        $payload = $profile->only([
            'hero_tagline',
            'ready_status',
            'full_name',
            'kunyah',
            'birth_place',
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
        ]);

        $payload['birth_date'] = $profile->birth_date->format('Y-m-d');
        $payload['is_published'] = '1';
        $payload['photo_visibility'] = 'blurred';
        $payload['current_city'] = 'Depok';
        $payload['photo'] = UploadedFile::fake()->image('profil.jpg', 800, 1000)->size(180);

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), $payload);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('status');

        $profile->refresh();
        $this->assertSame('Depok', $profile->current_city);
        $this->assertSame('blurred', $profile->photo_visibility);
        $this->assertNotNull($profile->photo_path);
        Storage::disk('public')->assertExists($profile->photo_path);
    }

    public function test_admin_can_upload_multiple_photos_set_primary_and_delete(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->first();
        $profile = TaarufProfile::query()->first();

        $basePayload = $profile->only([
            'hero_tagline', 'ready_status', 'full_name', 'kunyah', 'birth_place',
            'current_city', 'origin_city', 'marital_status', 'height_cm', 'weight_kg',
            'blood_type', 'health_notes', 'last_education', 'education_institution',
            'occupation', 'income_range', 'housing_readiness', 'manhaj_aqidah',
            'regular_studies', 'obligatory_worship', 'sunnah_habits', 'syari_appearance',
            'character_traits', 'hobbies', 'father_info', 'mother_info', 'sibling_position',
            'family_religious_background', 'parents_permission_status', 'marriage_vision',
            'post_marriage_plan', 'wife_criteria', 'flexible_criteria', 'taaruf_mechanism',
            'mediator_name', 'mediator_relation', 'mediator_whatsapp', 'mediator_email',
            'mediator_notes',
        ]);
        $basePayload['birth_date'] = $profile->birth_date->format('Y-m-d');
        $basePayload['is_published'] = '1';
        $basePayload['photo_visibility'] = 'visible';

        $payload = $basePayload;
        $payload['photos'] = [
            UploadedFile::fake()->image('foto1.jpg', 800, 1000)->size(150),
            UploadedFile::fake()->image('foto2.jpg', 800, 1000)->size(160),
        ];

        $this->actingAs($admin)->put(route('admin.profile.update'), $payload)->assertRedirect(route('admin.profile.edit'));

        $profile->load('photos');
        $this->assertCount(2, $profile->photos);

        $secondPhoto = $profile->photos->last();
        $firstPhoto = $profile->photos->first();

        // Set second photo as primary and delete first photo
        $updatePayload = $basePayload;
        $updatePayload['primary_photo_id'] = $secondPhoto->id;
        $updatePayload['delete_photos'] = [$firstPhoto->id];

        $this->actingAs($admin)->put(route('admin.profile.update'), $updatePayload)->assertRedirect(route('admin.profile.edit'));

        $profile->refresh()->load('photos');
        $this->assertCount(1, $profile->photos);
        $this->assertSame($secondPhoto->id, $profile->photos->first()->id);
        $this->assertTrue($profile->photos->first()->is_primary);
        Storage::disk('public')->assertMissing($firstPhoto->path);
        Storage::disk('public')->assertExists($secondPhoto->path);
    }

    public function test_admin_photo_crud_section_works(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->first();

        $this->actingAs($admin)
            ->get(route('admin.photos.index'))
            ->assertStatus(200)
            ->assertSee('Kelola Galeri Foto');

        // Create two photos
        $this->actingAs($admin)->post(route('admin.photos.store'), [
            'photos' => [
                UploadedFile::fake()->image('satu.jpg', 800, 1000)->size(120),
                UploadedFile::fake()->image('dua.jpg', 800, 1000)->size(140),
            ],
            'caption' => 'Foto Formal',
            'make_primary' => '1',
        ])->assertRedirect(route('admin.photos.index'));

        $profile = TaarufProfile::query()->with('photos')->first();
        $this->assertCount(2, $profile->photos);

        $first = $profile->photos->first();
        $second = $profile->photos->last();
        $this->assertTrue($first->is_primary);
        $this->assertSame('Foto Formal', $first->caption);

        // Update caption
        $this->actingAs($admin)->patch(route('admin.photos.update', $second), [
            'caption' => 'Foto Santai',
        ])->assertRedirect(route('admin.photos.index'));
        $this->assertSame('Foto Santai', $second->fresh()->caption);

        // Set primary & visibility
        $this->actingAs($admin)->patch(route('admin.photos.primary', $second))
            ->assertRedirect(route('admin.photos.index'));
        $this->assertTrue($second->fresh()->is_primary);

        $this->actingAs($admin)->patch(route('admin.photos.visibility'), [
            'photo_visibility' => 'blurred',
        ])->assertRedirect(route('admin.photos.index'));
        $this->assertSame('blurred', $profile->fresh()->photo_visibility);

        // Toggle individual photo show/hide switch
        $this->assertTrue($second->fresh()->is_visible);
        $this->actingAs($admin)->patch(route('admin.photos.toggle', $second))
            ->assertRedirect(route('admin.photos.index'));
        $this->assertFalse($second->fresh()->is_visible);

        // Delete photo
        $this->actingAs($admin)->delete(route('admin.photos.destroy', $first))
            ->assertRedirect(route('admin.photos.index'));
        $this->assertCount(1, $profile->fresh()->photos);
        Storage::disk('public')->assertMissing($first->path);
    }

    public function test_admin_photo_crud_returns_json_for_api_requests(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->first();

        $uploadRes = $this->actingAs($admin)->postJson(route('admin.photos.store'), [
            'photos' => [
                UploadedFile::fake()->image('api-foto.jpg', 800, 1000)->size(120),
            ],
            'caption' => 'API Foto',
        ]);

        $uploadRes->assertOk()
            ->assertJson(['ok' => true])
            ->assertJsonCount(1, 'photos');

        $photoId = $uploadRes->json('photos.0.id');

        $this->actingAs($admin)
            ->patchJson(route('admin.photos.toggle', $photoId))
            ->assertOk()
            ->assertJsonPath('photo.is_visible', false);

        $this->actingAs($admin)
            ->patchJson(route('admin.photos.update', $photoId), ['caption' => 'Updated'])
            ->assertOk()
            ->assertJsonPath('photo.caption', 'Updated');

        $this->actingAs($admin)
            ->deleteJson(route('admin.photos.destroy', $photoId))
            ->assertOk()
            ->assertJsonCount(0, 'photos');
    }

    public function test_admin_can_update_inquiry_status(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->first();

        $inquiry = TaarufInquiry::create([
            'sender_name' => 'Ustadz Ahmad',
            'sender_role' => 'Perantara / Ustadz',
            'candidate_name' => 'Khadijah',
            'candidate_age' => 24,
            'candidate_city' => 'Jakarta',
            'whatsapp_number' => '081299998888',
            'message' => 'Mohon izin menyampaikan biodata untuk proses ta\'aruf.',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.inquiries.update', $inquiry), [
            'status' => TaarufInquiry::STATUS_SCHEDULED,
            'admin_notes' => 'InsyaAllah nadzor dijadwalkan akhir pekan.',
        ]);

        $response->assertRedirect(route('admin.inquiries.show', $inquiry));
        $this->assertDatabaseHas('taaruf_inquiries', [
            'id' => $inquiry->id,
            'status' => TaarufInquiry::STATUS_SCHEDULED,
        ]);
    }
}
