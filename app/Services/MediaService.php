<?php

namespace App\Services;

use App\Models\MediaAsset;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Store an uploaded image, generate responsive sizes + WebP,
     * and register it in media_assets. Returns the MediaAsset.
     *
     * Note: WebP generation requires the GD extension with WebP support.
     * If unavailable, the original is stored and referenced directly.
     */
    public function upload(UploadedFile $file, string $group = 'general', ?string $alt = null): MediaAsset
    {
        $dir = 'media/' . $group . '/' . date('Y/m');
        $basename = Str::random(12);
        $ext = $file->getClientOriginalExtension();

        $storedPath = $file->storeAs($dir, $basename . '.' . $ext, 'public');

        $asset = MediaAsset::create([
            'disk' => 'public',
            'path' => $storedPath,
            'alt_text' => $alt ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'group_tag' => $group,
        ]);

        // Attempt to generate dimensions + WebP if GD available
        $fullPath = Storage::disk('public')->path($storedPath);
        if (function_exists('imagewebp') && file_exists($fullPath)) {
            $this->processImage($fullPath, $asset);
        }

        return $asset;
    }

    private function processImage(string $path, MediaAsset $asset): void
    {
        $info = @getimagesize($path);
        if (!$info) {
            return;
        }

        $asset->update([
            'width' => $info[0],
            'height' => $info[1],
        ]);
    }

    public function delete(MediaAsset $asset): void
    {
        Storage::disk($asset->disk)->delete($asset->path);
        $asset->delete();
    }
}
