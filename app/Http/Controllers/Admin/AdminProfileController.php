<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufProfile;
use App\Models\TaarufProfilePhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    public function edit(): View
    {
        $profile = TaarufProfile::query()->with('photos')->firstOrFail();

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = TaarufProfile::query()->with('photos')->firstOrFail();

        $validated = $request->validate([
            'is_published' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:webp,jpg,jpeg,png', 'max:1024'],
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => ['image', 'mimes:webp,jpg,jpeg,png', 'max:1024'],
            'delete_photos' => ['nullable', 'array'],
            'delete_photos.*' => ['integer'],
            'primary_photo_id' => ['nullable', 'integer'],
            'remove_photo' => ['nullable', 'boolean'],
            'photo_visibility' => ['nullable', 'in:visible,blurred,hidden'],
            'hero_tagline' => ['nullable', 'string', 'max:200'],
            'ready_status' => ['required', 'string', 'max:60'],

            'full_name' => ['required', 'string', 'max:120'],
            'kunyah' => ['nullable', 'string', 'max:80'],
            'birth_place' => ['required', 'string', 'max:80'],
            'birth_date' => ['required', 'date', 'before:today'],
            'current_city' => ['required', 'string', 'max:100'],
            'origin_city' => ['nullable', 'string', 'max:100'],
            'marital_status' => ['required', 'string', 'max:60'],
            'height_cm' => ['nullable', 'integer', 'min:130', 'max:220'],
            'weight_kg' => ['nullable', 'integer', 'min:35', 'max:180'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'health_notes' => ['nullable', 'string', 'max:1000'],
            'last_education' => ['required', 'string', 'max:100'],
            'education_institution' => ['nullable', 'string', 'max:140'],
            'occupation' => ['required', 'string', 'max:120'],
            'income_range' => ['nullable', 'string', 'max:100'],
            'housing_readiness' => ['nullable', 'string', 'max:1000'],

            'manhaj_aqidah' => ['required', 'string', 'max:2000'],
            'regular_studies' => ['nullable', 'string', 'max:2000'],
            'obligatory_worship' => ['required', 'string', 'max:2000'],
            'sunnah_habits' => ['nullable', 'string', 'max:2000'],
            'syari_appearance' => ['nullable', 'string', 'max:2000'],
            'character_traits' => ['nullable', 'string', 'max:2000'],
            'hobbies' => ['nullable', 'string', 'max:1000'],

            'father_info' => ['nullable', 'string', 'max:1000'],
            'mother_info' => ['nullable', 'string', 'max:1000'],
            'sibling_position' => ['nullable', 'string', 'max:120'],
            'family_religious_background' => ['nullable', 'string', 'max:1500'],
            'parents_permission_status' => ['nullable', 'string', 'max:1000'],

            'marriage_vision' => ['required', 'string', 'max:2500'],
            'post_marriage_plan' => ['nullable', 'string', 'max:2500'],
            'wife_criteria' => ['required', 'string', 'max:2500'],
            'flexible_criteria' => ['nullable', 'string', 'max:1500'],
            'taaruf_mechanism' => ['nullable', 'string', 'max:2500'],

            'mediator_name' => ['required', 'string', 'max:120'],
            'mediator_relation' => ['required', 'string', 'max:100'],
            'mediator_whatsapp' => ['required', 'string', 'max:30'],
            'mediator_email' => ['nullable', 'email', 'max:120'],
            'mediator_notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'photo.max' => 'Ukuran foto setelah kompresi maksimal 1 MB.',
            'photo.mimes' => 'Format foto harus WebP, JPG, JPEG, atau PNG.',
            'photos.max' => 'Maksimal unggah 6 foto sekaligus.',
            'photos.*.max' => 'Ukuran setiap foto setelah kompresi maksimal 1 MB.',
            'photos.*.mimes' => 'Format setiap foto harus WebP, JPG, JPEG, atau PNG.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        if (! isset($validated['photo_visibility'])) {
            $validated['photo_visibility'] = $profile->photo_visibility;
        }

        // Delete selected gallery photos
        $deleteIds = $request->input('delete_photos', []);
        if (! empty($deleteIds)) {
            $toDelete = $profile->photos()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $item) {
                Storage::disk('public')->delete($item->path);
                $item->delete();
            }
        }

        if ($request->boolean('remove_photo')) {
            foreach ($profile->photos as $item) {
                Storage::disk('public')->delete($item->path);
                $item->delete();
            }
            if ($profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }
            $validated['photo_path'] = null;
        }

        // Collect newly uploaded files (supports both single 'photo' and multi 'photos[]')
        $uploadedFiles = [];
        if ($request->hasFile('photos')) {
            $uploadedFiles = array_merge($uploadedFiles, $request->file('photos'));
        }
        if ($request->hasFile('photo')) {
            $uploadedFiles[] = $request->file('photo');
        }

        $nextOrder = (int) ($profile->photos()->max('sort_order') ?? 0);
        foreach ($uploadedFiles as $file) {
            $path = $file->store('photos', 'public');
            $nextOrder++;
            TaarufProfilePhoto::create([
                'taaruf_profile_id' => $profile->id,
                'path' => $path,
                'is_primary' => false,
                'sort_order' => $nextOrder,
            ]);
        }

        // Update primary photo selection
        $primaryId = $request->integer('primary_photo_id');
        if ($primaryId > 0 && $profile->photos()->where('id', $primaryId)->exists()) {
            $profile->photos()->update(['is_primary' => false]);
            $profile->photos()->where('id', $primaryId)->update(['is_primary' => true]);
        } elseif (! $profile->photos()->where('is_primary', true)->exists()) {
            $firstPhoto = $profile->photos()->orderBy('sort_order')->orderBy('id')->first();
            if ($firstPhoto) {
                $firstPhoto->update(['is_primary' => true]);
            }
        }

        $primaryPhoto = $profile->photos()->orderByDesc('is_primary')->orderBy('sort_order')->first();
        $validated['photo_path'] = $primaryPhoto?->path;

        unset($validated['photo'], $validated['photos'], $validated['delete_photos'], $validated['primary_photo_id'], $validated['remove_photo']);

        $profile->update($validated);

        return redirect()
            ->route('admin.profile.edit')
            ->with('status', 'Biodata CV Ta\'aruf berhasil diperbarui.');
    }
}
