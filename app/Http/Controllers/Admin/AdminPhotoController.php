<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufProfile;
use App\Models\TaarufProfilePhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPhotoController extends Controller
{
    public function index(): View
    {
        $profile = TaarufProfile::query()->with('photos')->firstOrFail();

        return view('admin.photos.index', [
            'profile' => $profile,
            'photos' => $profile->photos,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $profile = TaarufProfile::query()->with('photos')->firstOrFail();

        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:6'],
            'photos.*' => ['required', 'image', 'mimes:webp,jpg,jpeg,png', 'max:1024'],
            'caption' => ['nullable', 'string', 'max:120'],
            'make_primary' => ['nullable', 'boolean'],
        ], [
            'photos.required' => 'Pilih minimal satu foto untuk diunggah.',
            'photos.max' => 'Maksimal unggah 6 foto sekaligus.',
            'photos.*.max' => 'Ukuran setiap foto setelah kompresi maksimal 1 MB.',
            'photos.*.mimes' => 'Format foto harus WebP, JPG, JPEG, atau PNG.',
        ]);

        $hasPrimary = $profile->photos()->where('is_primary', true)->exists();
        $makePrimary = $request->boolean('make_primary') || ! $hasPrimary;
        $nextOrder = (int) ($profile->photos()->max('sort_order') ?? 0);

        if ($makePrimary && $hasPrimary) {
            $profile->photos()->update(['is_primary' => false]);
        }

        foreach ($request->file('photos') as $index => $file) {
            $path = $file->store('photos', 'public');
            $nextOrder++;

            TaarufProfilePhoto::create([
                'taaruf_profile_id' => $profile->id,
                'path' => $path,
                'caption' => $request->input('caption'),
                'is_primary' => $makePrimary && $index === 0,
                'sort_order' => $nextOrder,
            ]);
        }

        $this->syncProfilePrimaryPhoto($profile);

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Foto baru berhasil dikompresi dan disimpan ke galeri.');
    }

    public function updateVisibility(Request $request): RedirectResponse
    {
        $profile = TaarufProfile::query()->firstOrFail();

        $validated = $request->validate([
            'photo_visibility' => ['required', 'in:visible,blurred,hidden'],
        ]);

        $profile->update($validated);

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Mode privasi tampilan foto berhasil diperbarui.');
    }

    public function update(Request $request, TaarufProfilePhoto $photo): RedirectResponse
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:120'],
        ]);

        $photo->update($validated);

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Keterangan foto berhasil diperbarui.');
    }

    public function setPrimary(TaarufProfilePhoto $photo): RedirectResponse
    {
        $profile = $photo->profile;

        $profile->photos()->update(['is_primary' => false]);
        $photo->update(['is_primary' => true]);

        $this->syncProfilePrimaryPhoto($profile);

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Foto utama berhasil diganti.');
    }

    public function destroy(TaarufProfilePhoto $photo): RedirectResponse
    {
        $profile = $photo->profile;
        $wasPrimary = $photo->is_primary;

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        if ($wasPrimary) {
            $nextPhoto = $profile->photos()->orderBy('sort_order')->orderBy('id')->first();
            if ($nextPhoto) {
                $nextPhoto->update(['is_primary' => true]);
            }
        }

        $this->syncProfilePrimaryPhoto($profile);

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }

    private function syncProfilePrimaryPhoto(TaarufProfile $profile): void
    {
        $primary = $profile->photos()->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id')->first();
        $profile->update(['photo_path' => $primary?->path]);
    }
}
