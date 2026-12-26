<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $filename = $file->hashName();
        $storedPath = Storage::disk(config('filesystems.media_disk', 'media_local'))
            ->putFileAs($directory, $file, $filename);

        if ($storedPath === false) {
            throw new RuntimeException("Unable to store uploaded media in [{$directory}].");
        }

        return $filename;
    }

    public function uploadLocalFile(string $sourcePath, string $destination): void
    {
        if (!File::isFile($sourcePath)) {
            throw new RuntimeException("Local media file does not exist: {$sourcePath}");
        }

        $stream = fopen($sourcePath, 'rb');
        if ($stream === false) {
            throw new RuntimeException("Unable to read local media file: {$sourcePath}");
        }

        try {
            $mimeType = File::mimeType($sourcePath);
            $stored = Storage::disk(config('filesystems.media_disk', 'media_local'))
                ->put($destination, $stream, array_filter(['mimetype' => $mimeType]));
        } finally {
            fclose($stream);
        }

        if (!$stored) {
            throw new RuntimeException("Unable to copy local media file: {$sourcePath}");
        }
    }

    public function delete(string $directory, string $filename): void
    {
        $deleted = Storage::disk(config('filesystems.media_disk', 'media_local'))
            ->delete($this->key($directory, $filename));

        if (!$deleted) {
            throw new RuntimeException("Unable to delete media file [{$directory}/{$filename}].");
        }
    }

    public function url(string $directory, string $filename): string
    {
        $key = $this->key($directory, $filename);
        $disk = config('filesystems.media_disk', 'media_local');

        if ($disk === 'media_local') {
            return asset($key);
        }

        if ($disk === 'neon') {
            $diskConfig = config('filesystems.disks.neon', []);
            $baseUrl = $diskConfig['url'] ?? null;

            if (!$baseUrl) {
                $endpoint = rtrim($diskConfig['endpoint'] ?? '', '/');
                $bucket = $diskConfig['bucket'] ?? '';

                if ($endpoint === '' || $bucket === '') {
                    throw new RuntimeException('Neon Object Storage endpoint and bucket must be configured.');
                }

                $baseUrl = $endpoint.'/'.rawurlencode($bucket);
            }

            $encodedKey = implode('/', array_map('rawurlencode', explode('/', $key)));

            return rtrim($baseUrl, '/').'/'.$encodedKey;
        }

        /** @var FilesystemAdapter $storageDisk */
        $storageDisk = Storage::disk($disk);

        return $storageDisk->url($key);
    }

    private function key(string $directory, string $filename): string
    {
        return trim($directory, '/').'/'.ltrim($filename, '/');
    }
}
