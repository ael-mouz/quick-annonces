<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores uploaded pictures.
 *
 * When CLOUDINARY_URL is set (cloudinary://key:secret@cloud_name) pictures are
 * uploaded to Cloudinary and the full https URL is returned. Otherwise they are
 * saved in public/images and the file name is returned.
 */
class ImageStorage
{
    public function store(UploadedFile $file): string
    {
        $cloudinary = $this->cloudinaryCredentials();

        return $cloudinary ? $this->storeOnCloudinary($file, $cloudinary) : $this->storeLocally($file);
    }

    private function storeLocally(UploadedFile $file): string
    {
        $name = time() . '_' . Str::random(8) . '.' . ($file->guessExtension() ?: $file->getClientOriginalExtension());
        $file->move(public_path('images'), $name);

        return $name;
    }

    private function storeOnCloudinary(UploadedFile $file, array $credentials): string
    {
        $params = [
            'folder' => config('services.cloudinary.folder', 'quick-annonce'),
            'timestamp' => time(),
        ];
        ksort($params);
        $toSign = collect($params)->map(fn ($value, $key) => "$key=$value")->implode('&');
        $params['signature'] = sha1($toSign . $credentials['secret']);
        $params['api_key'] = $credentials['key'];

        $response = Http::timeout(30)
            ->attach('file', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName())
            ->post("https://api.cloudinary.com/v1_1/{$credentials['cloud']}/image/upload", $params);

        if (!$response->successful() || !$response->json('secure_url')) {
            throw new RuntimeException('Image upload failed: ' . $response->body());
        }

        return $response->json('secure_url');
    }

    private function cloudinaryCredentials(): ?array
    {
        $url = config('services.cloudinary.url');
        if (!$url) {
            return null;
        }

        $parts = parse_url($url);
        if (empty($parts['user']) || empty($parts['pass']) || empty($parts['host'])) {
            return null;
        }

        return [
            'key' => $parts['user'],
            'secret' => $parts['pass'],
            'cloud' => $parts['host'],
        ];
    }
}
