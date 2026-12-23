<?php

use App\Data\Media\MediaUploadData;
use App\Models\Media;
use App\Services\Media\ImageProcessingService;
use App\Services\Media\MediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Mockery;

beforeEach(function () {
    Storage::fake('public');

    $this->service = app(ImageProcessingService::class);
});

it('cleans up the original asset when webp processing fails', function () {
    $file = UploadedFile::fake()->image(
        'failed-webp.jpg',
        1200,
        800,
    );

    $disk = Storage::disk('public');

    $diskMock = Mockery::mock();

    $diskMock->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-webp.jpg',
            Mockery::type('string'),
        )
        ->andReturnUsing(
            function (string $path, string $contents) use ($disk): bool {
                return $disk->put($path, $contents);
            },
        );

    $diskMock->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-webp.webp',
            Mockery::type('string'),
        )
        ->andThrow(
            new RuntimeException('Simulated WebP encoding failure.'),
        );

    $diskMock->shouldReceive('delete')
        ->once()
        ->with(['media/test/failed-webp.jpg'])
        ->andReturnUsing(
            function (array $paths) use ($disk): bool {
                return $disk->delete($paths);
            },
        );

    Storage::shouldReceive('disk')
        ->with('public')
        ->andReturn($diskMock);

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'failed-webp',
    ))
        ->toThrow(
            RuntimeException::class,
            'Simulated WebP encoding failure.',
        );

    $disk->assertMissing('media/test/failed-webp.jpg');
});

it('converts a jpeg image to webp while preserving the original', function () {
    $file = UploadedFile::fake()->image(
        'gedung-dinas.jpg',
        1200,
        800,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'gedung-dinas',
    );

    expect($result)
        ->toHaveKeys([
            'original_path',
            'webp_path',
            'thumbnail_path',
            'width',
            'height',
            'mime_type',
        ])
        ->and($result['width'])->toBe(1200)
        ->and($result['height'])->toBe(800)
        ->and($result['mime_type'])->toBe('image/jpeg');

    Storage::disk('public')
        ->assertExists($result['original_path']);

    Storage::disk('public')
        ->assertExists($result['webp_path']);

    Storage::disk('public')
        ->assertExists($result['thumbnail_path']);

    expect($result['webp_path'])
        ->toEndWith('.webp');

    expect($result['thumbnail_path'])
        ->toEndWith('.webp');
});

it('converts a png image to webp', function () {
    $file = UploadedFile::fake()->image(
        'logo.png',
        1000,
        600,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'logo',
    );

    expect($result['mime_type'])
        ->toBe('image/png');

    Storage::disk('public')
        ->assertExists($result['original_path']);

    Storage::disk('public')
        ->assertExists($result['webp_path']);

    Storage::disk('public')
        ->assertExists($result['thumbnail_path']);
});

it('does not create a webp conversion for an existing webp image', function () {
    $file = UploadedFile::fake()->image(
        'banner.webp',
        1200,
        800,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'banner',
    );

    expect($result['mime_type'])
        ->toBe('image/webp');

    Storage::disk('public')
        ->assertExists($result['original_path']);

    Storage::disk('public')
        ->assertMissing($result['webp_path']);

    Storage::disk('public')
        ->assertExists($result['thumbnail_path']);
});

it('preserves the original image dimensions', function () {
    $file = UploadedFile::fake()->image(
        'photo.jpg',
        1600,
        900,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'photo',
    );

    expect($result['width'])
        ->toBe(1600)
        ->and($result['height'])
        ->toBe(900);
});

it('creates a thumbnail without exceeding the maximum thumbnail dimensions', function () {
    $file = UploadedFile::fake()->image(
        'large-photo.jpg',
        2400,
        1600,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'large-photo',
    );

    $thumbnail = Storage::disk('public')
        ->get($result['thumbnail_path']);

    expect($thumbnail)
        ->not->toBeEmpty();
});

it('rejects images that exceed the maximum source dimensions', function () {
    $file = UploadedFile::fake()->image(
        'too-large.jpg',
        5000,
        5000,
    );

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'too-large',
    ))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects oversized image dimensions before decoding the image', function () {
    $file = UploadedFile::fake()->image(
        'oversized.jpg',
        5000,
        5000,
    );

    $manager = Mockery::mock(
        ImageManager::class,
    );

    $manager->shouldNotReceive('decodeSplFileInfo');

    $service = new ImageProcessingService($manager);

    expect(fn () => $service->process(
        file: $file,
        directory: 'media/test',
        filename: 'oversized',
    ))->toThrow(
        InvalidArgumentException::class,
        'Image dimensions exceed the maximum allowed size.',
    );
});

it('accepts an image at the maximum source dimensions', function () {
    $file = UploadedFile::fake()->image(
        'maximum-size.jpg',
        4000,
        4000,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'maximum-size',
    );

    expect($result['width'])
        ->toBe(4000)
        ->and($result['height'])
        ->toBe(4000);

    Storage::disk('public')
        ->assertExists($result['original_path']);

    Storage::disk('public')
        ->assertExists($result['webp_path']);

    Storage::disk('public')
        ->assertExists($result['thumbnail_path']);
});

it('rejects an image wider than the maximum source width', function () {
    $file = UploadedFile::fake()->image(
        'too-wide.jpg',
        4001,
        4000,
    );

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'too-wide',
    ))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects an image taller than the maximum source height', function () {
    $file = UploadedFile::fake()->image(
        'too-tall.jpg',
        4000,
        4001,
    );

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'too-tall',
    ))
        ->toThrow(InvalidArgumentException::class);
});

it('preserves the aspect ratio of a landscape thumbnail', function () {
    $file = UploadedFile::fake()->image(
        'landscape.jpg',
        2400,
        1600,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'landscape',
    );

    $thumbnailPath = Storage::disk('public')
        ->path($result['thumbnail_path']);

    $thumbnailImage = getimagesize($thumbnailPath);

    expect($thumbnailImage)
        ->not->toBeFalse();

    [$width, $height] = $thumbnailImage;

    expect($width)
        ->toBe(400)
        ->and($height)
        ->toBe(267);
});

it('preserves the aspect ratio of a portrait thumbnail', function () {
    $file = UploadedFile::fake()->image(
        'portrait.jpg',
        1600,
        2400,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'portrait',
    );

    $thumbnailPath = Storage::disk('public')
        ->path($result['thumbnail_path']);

    $thumbnailImage = getimagesize($thumbnailPath);

    expect($thumbnailImage)
        ->not->toBeFalse();

    [$width, $height] = $thumbnailImage;

    expect($width)
        ->toBe(267)
        ->and($height)
        ->toBe(400);
});

it('creates a square thumbnail for a square image', function () {
    $file = UploadedFile::fake()->image(
        'square.jpg',
        2000,
        2000,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'square',
    );

    $thumbnailPath = Storage::disk('public')
        ->path($result['thumbnail_path']);

    $thumbnailImage = getimagesize($thumbnailPath);

    expect($thumbnailImage)
        ->not->toBeFalse();

    [$width, $height] = $thumbnailImage;

    expect($width)
        ->toBe(400)
        ->and($height)
        ->toBe(400);
});

it('creates only a thumbnail for an existing webp source', function () {
    $file = UploadedFile::fake()->image(
        'existing.webp',
        1200,
        800,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'existing',
    );

    expect($result['webp_path'])
        ->toBeNull();

    Storage::disk('public')
        ->assertExists($result['original_path']);

    Storage::disk('public')
        ->assertExists($result['thumbnail_path']);
});

it('uses a safe extension derived from the validated mime type', function () {
    $file = UploadedFile::fake()->image(
        'photo.php.jpg',
        1200,
        800,
    );

    $result = $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'safe-photo',
    );

    expect($result['original_path'])
        ->toBe('media/test/safe-photo.jpg');

    Storage::disk('public')
        ->assertExists('media/test/safe-photo.jpg');

    Storage::disk('public')
        ->assertMissing('media/test/safe-photo.php.jpg');
});

it('rejects unsupported image mime types', function () {
    $file = UploadedFile::fake()->create(
        'malicious.php',
        10,
        'application/x-httpd-php',
    );

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'malicious',
    ))
        ->toThrow(InvalidArgumentException::class);
});

it('processes uploaded images into original, webp, and thumbnail assets', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image(
        'gedung-dinas.jpg',
        1200,
        800,
    );

    $data = new MediaUploadData(
        file: $file,
        altText: 'Gedung Dinas',
        caption: 'Gedung Dinas Arsip dan Perpustakaan',
    );

    $media = app(MediaService::class)
        ->upload($data);

    expect($media)
        ->toBeInstanceOf(Media::class)
        ->and($media->mime_type)
        ->toBe('image/jpeg')
        ->and($media->extension)
        ->toBe('jpg')
        ->and($media->path)
        ->toMatch('/^media\/\d{4}\/\d{2}$/')
        ->and($media->file_name)
        ->toEndWith('.jpg');

    Storage::disk('public')
        ->assertExists(
            $media->path.'/'.$media->file_name,
        );

    expect($media->metadata)
        ->toHaveKey('variants')
        ->and($media->metadata['variants'])
        ->toHaveKeys([
            'webp',
            'thumbnail',
        ]);

    Storage::disk('public')
        ->assertExists(
            $media->metadata['variants']['webp'],
        );

    Storage::disk('public')
        ->assertExists(
            $media->metadata['variants']['thumbnail'],
        );
});

it('cleans up partially created image assets when processing fails', function () {
    $file = UploadedFile::fake()->image(
        'gedung-dinas.jpg',
        1200,
        800,
    );

    $disk = Mockery::mock();

    $disk
        ->shouldReceive('put')
        ->once()
        ->with(
            'media/test/gedung-dinas.jpg',
            Mockery::type('string'),
        )
        ->andReturnTrue();

    $disk
        ->shouldReceive('put')
        ->once()
        ->with(
            'media/test/gedung-dinas.webp',
            Mockery::type('string'),
        )
        ->andThrow(
            new RuntimeException(
                'Simulated WebP processing failure.',
            ),
        );

    $disk
        ->shouldReceive('delete')
        ->once()
        ->with([
            'media/test/gedung-dinas.jpg',
        ])
        ->andReturnTrue();

    Storage::shouldReceive('disk')
        ->atLeast()
        ->once()
        ->with('public')
        ->andReturn($disk);

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'gedung-dinas',
    ))
        ->toThrow(
            RuntimeException::class,
            'Simulated WebP processing failure.',
        );
});

it('deletes the original asset after webp processing fails', function () {
    $file = UploadedFile::fake()->image(
        'failed-webp.jpg',
        1200,
        800,
    );

    $disk = Mockery::mock();

    $disk->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-webp.jpg',
            Mockery::type('string'),
        )
        ->andReturn(true);

    $disk->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-webp.webp',
            Mockery::type('string'),
        )
        ->andThrow(
            new RuntimeException(
                'Simulated WebP encoding failure.',
            ),
        );

    $disk->shouldReceive('delete')
        ->once()
        ->with([
            'media/test/failed-webp.jpg',
        ])
        ->andReturn(true);

    Storage::shouldReceive('disk')
        ->with('public')
        ->andReturn($disk);

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'failed-webp',
    ))
        ->toThrow(
            RuntimeException::class,
            'Simulated WebP encoding failure.',
        );
});

it('cleans up original and webp assets when thumbnail processing fails', function () {
    $file = UploadedFile::fake()->image(
        'failed-thumbnail.jpg',
        1200,
        800,
    );

    $disk = Mockery::mock();

    $disk->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-thumbnail.jpg',
            Mockery::type('string'),
        )
        ->andReturn(true);

    $disk->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-thumbnail.webp',
            Mockery::type('string'),
        )
        ->andReturn(true);

    $disk->shouldReceive('put')
        ->once()
        ->with(
            'media/test/failed-thumbnail-thumb.webp',
            Mockery::type('string'),
        )
        ->andThrow(
            new RuntimeException(
                'Simulated thumbnail storage failure.',
            ),
        );

    $disk->shouldReceive('delete')
        ->once()
        ->with([
            'media/test/failed-thumbnail.jpg',
            'media/test/failed-thumbnail.webp',
        ])
        ->andReturn(true);

    Storage::shouldReceive('disk')
        ->with('public')
        ->andReturn($disk);

    expect(fn () => $this->service->process(
        file: $file,
        directory: 'media/test',
        filename: 'failed-thumbnail',
    ))
        ->toThrow(
            RuntimeException::class,
            'Simulated thumbnail storage failure.',
        );
});

it('rejects an image with invalid image content before storing any asset', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->create(
        'corrupt.jpg',
        10,
        'image/jpeg',
    );

    $service = app(ImageProcessingService::class);

    expect(fn () => $service->process(
        file: $file,
        directory: 'media/2026/12',
        filename: 'corrupt-test',
    ))->toThrow(InvalidArgumentException::class);

    Storage::disk('public')->assertDirectoryEmpty('media/2026/12');
});

it('logs a warning when cleanup of partially created assets fails', function () {
    Storage::fake('public');

    $file = UploadedFile::fake()->image(
        'cleanup-failure.jpg',
        1200,
        800,
    );

    $disk = Storage::disk('public');
    $diskMock = Mockery::mock($disk)->makePartial();

    // Penyimpanan original berhasil.
    $diskMock->shouldReceive('put')
        ->once()
        ->ordered()
        ->andReturnTrue();

    // Penyimpanan WebP gagal.
    $diskMock->shouldReceive('put')
        ->once()
        ->ordered()
        ->andThrow(
            new RuntimeException('Simulated WebP storage failure.'),
        );

    // Penghapusan original juga gagal.
    $diskMock->shouldReceive('delete')
        ->once()
        ->with(['media/2026/12/cleanup-failure.jpg'])
        ->andReturnFalse();

    Storage::shouldReceive('disk')
        ->with('public')
        ->andReturn($diskMock);

    Log::shouldReceive('warning')
        ->once()
        ->withArgs(
            fn (string $message, array $context): bool => $message === 'Failed to clean up image assets after processing failure.'
                && isset($context['paths']),
        );

    $service = new ImageProcessingService;

    expect(fn () => $service->process(
        file: $file,
        directory: 'media/2026/12',
        filename: 'cleanup-failure',
    ))->toThrow(
        RuntimeException::class,
        'Simulated WebP storage failure.',
    );
});
