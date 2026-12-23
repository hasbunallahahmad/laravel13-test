<?php

declare(strict_types=1);

use App\Rules\Media\ValidImageContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

uses(TestCase::class);

it('rejects an image file whose content cannot be decoded', function () {
    $file = UploadedFile::fake()->create(
        'fake-image.jpg',
        10,
        'image/jpeg',
    );

    $validator = Validator::make(
        ['file' => $file],
        ['file' => [new ValidImageContent]],
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('file'))->toBeTrue();
});

it('accepts a valid jpeg image', function () {
    $file = UploadedFile::fake()->image('photo.jpg', 800, 600);

    $validator = Validator::make(
        ['file' => $file],
        ['file' => [new ValidImageContent]],
    );

    expect($validator->passes())->toBeTrue();
});

it('accepts a valid png image', function () {
    $file = UploadedFile::fake()->image('photo.png', 800, 600);

    $validator = Validator::make(
        ['file' => $file],
        ['file' => [new ValidImageContent]],
    );

    expect($validator->passes())->toBeTrue();
});

it('accepts a valid webp image', function () {
    $file = UploadedFile::fake()->image('photo.webp', 800, 600);

    $validator = Validator::make(
        ['file' => $file],
        ['file' => [new ValidImageContent]],
    );

    expect($validator->passes())->toBeTrue();
});

it('rejects images exceeding the maximum dimensions', function () {
    $file = UploadedFile::fake()->image(
        'oversized.jpg',
        4001,
        4001,
    );

    $validator = Validator::make(
        ['file' => $file],
        ['file' => [new ValidImageContent]],
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('file'))->toBeTrue();
});

it('skips validation for non-image files', function () {
    $file = UploadedFile::fake()->create(
        'dokumen.pdf',
        100,
        'application/pdf',
    );

    $validator = Validator::make(
        ['file' => $file],
        ['file' => [new ValidImageContent]],
    );

    expect($validator->fails())->toBeFalse();
});
