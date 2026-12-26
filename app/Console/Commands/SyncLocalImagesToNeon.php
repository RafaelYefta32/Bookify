<?php

namespace App\Console\Commands;

use App\Support\MediaStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SyncLocalImagesToNeon extends Command
{
    protected $signature = 'media:sync-local-to-neon';

    protected $description = 'Copy existing local book and profile images to Neon Object Storage';

    public function handle(MediaStorage $mediaStorage): int
    {
        if (config('filesystems.media_disk') !== 'neon') {
            $this->error('Set MEDIA_DISK=neon before syncing local images.');

            return self::FAILURE;
        }

        $uploaded = 0;
        foreach (['bookCover', 'profilePicture'] as $directory) {
            $localDirectory = public_path($directory);
            if (!File::isDirectory($localDirectory)) {
                $this->error("Local image directory does not exist: {$localDirectory}");

                return self::FAILURE;
            }

            foreach (File::files($localDirectory) as $file) {
                $mediaStorage->uploadLocalFile(
                    $file->getPathname(),
                    $directory.'/'.$file->getFilename()
                );
                $uploaded++;
            }
        }

        $this->info("Uploaded {$uploaded} local image files to Neon Object Storage.");

        return self::SUCCESS;
    }
}
