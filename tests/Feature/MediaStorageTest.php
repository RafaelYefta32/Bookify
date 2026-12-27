<?php

namespace Tests\Feature;

use App\Support\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    public function test_uploaded_media_is_stored_and_deleted_from_the_configured_disk(): void
    {
        config(['filesystems.media_disk' => 'media_local']);
        Storage::fake('media_local');

        $storage = app(MediaStorage::class);
        $filename = $storage->store(
            UploadedFile::fake()->image('cover.jpg'),
            'bookCover'
        );
        $key = 'bookCover/'.$filename;

        Storage::disk('media_local')->assertExists($key);
        $this->assertSame(asset($key), $storage->url('bookCover', $filename));

        $storage->delete('bookCover', $filename);
        Storage::disk('media_local')->assertMissing($key);
    }

    public function test_neon_public_object_urls_do_not_resolve_storage_credentials(): void
    {
        config([
            'filesystems.media_disk' => 'neon',
            'filesystems.disks.neon' => [
                'driver' => 's3',
                'region' => 'ap-southeast-1',
                'bucket' => 'bookify-media',
                'endpoint' => 'https://branch.storage.c-2.ap-southeast-1.aws.neon.tech',
                'use_path_style_endpoint' => true,
                'throw' => true,
            ],
        ]);
        Storage::shouldReceive('disk')->never();

        $this->assertSame(
            'https://branch.storage.c-2.ap-southeast-1.aws.neon.tech/bookify-media/profilePicture/defaultpp.jpg',
            app(MediaStorage::class)->url('profilePicture', 'defaultpp.jpg')
        );
    }

    public function test_neon_uploads_fail_fast_when_credentials_are_missing(): void
    {
        config([
            'filesystems.media_disk' => 'neon',
            'filesystems.disks.neon' => [
                'driver' => 's3',
                'key' => null,
                'secret' => '',
                'region' => 'ap-southeast-1',
                'bucket' => 'bookify-media',
                'endpoint' => 'https://branch.storage.c-2.ap-southeast-1.aws.neon.tech',
                'use_path_style_endpoint' => true,
                'throw' => true,
            ],
        ]);
        Storage::shouldReceive('disk')->never();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('NEON_STORAGE_ACCESS_KEY_ID (or AWS_ACCESS_KEY_ID), NEON_STORAGE_SECRET_ACCESS_KEY (or AWS_SECRET_ACCESS_KEY)');

        app(MediaStorage::class)->store(
            UploadedFile::fake()->image('cover.jpg'),
            'bookCover'
        );
    }

    public function test_local_image_files_can_be_copied_to_the_configured_disk(): void
    {
        config(['filesystems.media_disk' => 'media_local']);
        Storage::fake('media_local');
        $localPath = tempnam(sys_get_temp_dir(), 'bookify-image-');
        file_put_contents($localPath, 'image bytes');

        try {
            app(MediaStorage::class)->uploadLocalFile($localPath, 'bookCover/local.jpg');

            Storage::disk('media_local')->assertExists('bookCover/local.jpg');
        } finally {
            unlink($localPath);
        }
    }

    public function test_product_view_renders_cover_for_query_builder_records(): void
    {
        config(['filesystems.media_disk' => 'media_local']);

        $html = view('components.product.product', [
            'item' => (object) [
                'ISBN' => '9781234567890',
                'Cover' => 'cover.jpg',
                'Judul' => 'Test Book',
                'Author' => 'Test Author',
                'Harga' => 1000,
            ],
        ])->render();

        $this->assertStringContainsString(asset('bookCover/cover.jpg'), $html);
    }
}
