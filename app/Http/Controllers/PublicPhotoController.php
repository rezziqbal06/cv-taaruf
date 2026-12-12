<?php

namespace App\Http\Controllers;

use App\Models\TaarufProfilePhoto;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PublicPhotoController extends Controller
{
    public function show(TaarufProfilePhoto $photo): Response
    {
        $profile = $photo->profile;
        if (! $profile) {
            abort(404);
        }

        $isAdmin = auth()->check();
        if (! $isAdmin) {
            if (! $profile->is_published || ! $photo->is_visible || $profile->photo_visibility === 'hidden') {
                abort(404);
            }
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($photo->path)) {
            abort(404);
        }

        $contents = $disk->get($photo->path);
        if ($contents === null) {
            abort(404);
        }

        if (! $isAdmin && $profile->photo_visibility === 'blurred') {
            $blurred = $this->blurImageContents($contents);
            if ($blurred === null) {
                abort(404);
            }

            return response($blurred['bytes'], 200, [
                'Content-Type' => $blurred['mime'],
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
            ]);
        }

        $mimeType = $this->detectSafeImageMime($contents);

        return response($contents, 200, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * Generate a server-side blurred JPEG so unblurred pixels never reach public clients.
     *
     * @return array{bytes: string, mime: string}|null
     */
    private function blurImageContents(string $bytes): ?array
    {
        $source = @imagecreatefromstring($bytes);
        if ($source === false) {
            return null;
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);
        if ($origWidth < 1 || $origHeight < 1) {
            return null;
        }

        $smallWidth = max(12, min(28, (int) round($origWidth * 0.08)));
        $smallHeight = max(12, min(28, (int) round($origHeight * 0.08)));

        $tiny = imagecreatetruecolor($smallWidth, $smallHeight);
        $output = imagecreatetruecolor($origWidth, $origHeight);

        if ($tiny === false || $output === false) {
            return null;
        }

        imagecopyresampled($tiny, $source, 0, 0, 0, 0, $smallWidth, $smallHeight, $origWidth, $origHeight);
        imagefilter($tiny, IMG_FILTER_GAUSSIAN_BLUR);
        imagefilter($tiny, IMG_FILTER_GAUSSIAN_BLUR);

        imagecopyresampled($output, $tiny, 0, 0, 0, 0, $origWidth, $origHeight, $smallWidth, $smallHeight);
        for ($i = 0; $i < 6; $i++) {
            imagefilter($output, IMG_FILTER_GAUSSIAN_BLUR);
        }

        ob_start();
        $encoded = imagejpeg($output, null, 72);
        $jpegBytes = ob_get_clean();

        unset($source, $tiny, $output);

        if (! $encoded || ! is_string($jpegBytes) || $jpegBytes === '') {
            return null;
        }

        return [
            'bytes' => $jpegBytes,
            'mime' => 'image/jpeg',
        ];
    }

    private function detectSafeImageMime(string $bytes): string
    {
        $info = @getimagesizefromstring($bytes);
        $mime = is_array($info) ? ($info['mime'] ?? '') : '';

        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            ? $mime
            : 'image/jpeg';
    }
}
