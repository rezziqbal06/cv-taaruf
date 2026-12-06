<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaarufProfile;
use App\Models\TaarufProfilePhoto;
use Illuminate\Http\JsonResponse;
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

    public function store(Request $request): RedirectResponse|JsonResponse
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
                'is_visible' => true,
                'sort_order' => $nextOrder,
            ]);
        }

        $this->syncProfilePrimaryPhoto($profile);

        if ($request->expectsJson()) {
            $photos = $profile->photos()->get()->map(fn (TaarufProfilePhoto $p) => $this->serializePhoto($p));

            return response()->json([
                'ok' => true,
                'message' => 'Foto baru berhasil dikompresi dan disimpan ke galeri.',
                'photos' => $photos,
            ]);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Foto baru berhasil dikompresi dan disimpan ke galeri.');
    }

    public function updateVisibility(Request $request): RedirectResponse|JsonResponse
    {
        $profile = TaarufProfile::query()->firstOrFail();

        $validated = $request->validate([
            'photo_visibility' => ['required', 'in:visible,blurred,hidden'],
        ]);

        $profile->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Mode privasi tampilan foto berhasil diperbarui.',
                'photo_visibility' => $profile->photo_visibility,
            ]);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Mode privasi tampilan foto berhasil diperbarui.');
    }

    public function update(Request $request, TaarufProfilePhoto $photo): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:120'],
        ]);

        $photo->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Keterangan foto berhasil diperbarui.',
                'photo' => $this->serializePhoto($photo->fresh()),
            ]);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Keterangan foto berhasil diperbarui.');
    }

    public function setPrimary(Request $request, TaarufProfilePhoto $photo): RedirectResponse|JsonResponse
    {
        $profile = $photo->profile;

        $profile->photos()->update(['is_primary' => false]);
        $photo->update(['is_primary' => true]);

        $this->syncProfilePrimaryPhoto($profile);

        if ($request->expectsJson()) {
            $photos = $profile->photos()->get()->map(fn (TaarufProfilePhoto $p) => $this->serializePhoto($p));

            return response()->json([
                'ok' => true,
                'message' => 'Foto utama berhasil diganti.',
                'primary_id' => $photo->id,
                'photos' => $photos,
            ]);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Foto utama berhasil diganti.');
    }

    public function toggleVisibility(Request $request, TaarufProfilePhoto $photo): RedirectResponse|JsonResponse
    {
        $photo->update(['is_visible' => ! $photo->is_visible]);

        $message = $photo->is_visible
            ? 'Foto ditampilkan di halaman publik.'
            : 'Foto disembunyikan dari halaman publik.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'photo' => $this->serializePhoto($photo->fresh()),
            ]);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('status', $message);
    }

    public function destroy(Request $request, TaarufProfilePhoto $photo): RedirectResponse|JsonResponse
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

        if ($request->expectsJson()) {
            $photos = $profile->photos()->get()->map(fn (TaarufProfilePhoto $p) => $this->serializePhoto($p));

            return response()->json([
                'ok' => true,
                'message' => 'Foto berhasil dihapus dari galeri.',
                'photos' => $photos,
            ]);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }

    private function syncProfilePrimaryPhoto(TaarufProfile $profile): void
    {
        $primary = $profile->photos()->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id')->first();
        $profile->update(['photo_path' => $primary?->path]);
    }

    private function serializePhoto(TaarufProfilePhoto $photo): array
    {
        return [
            'id' => $photo->id,
            'url' => $photo->url,
            'caption' => $photo->caption ?? '',
            'is_primary' => (bool) $photo->is_primary,
            'is_visible' => (bool) $photo->is_visible,
            'update_url' => route('admin.photos.update', $photo),
            'primary_url' => route('admin.photos.primary', $photo),
            'toggle_url' => route('admin.photos.toggle', $photo),
            'destroy_url' => route('admin.photos.destroy', $photo),
        ];
    }
}
