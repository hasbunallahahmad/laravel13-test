<?php

declare(strict_types=1);

namespace App\Rules\Media;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

final class ValidImageContent implements ValidationRule
{
    private const MAX_WIDTH = 4000;

    private const MAX_HEIGHT = 4000;

    /**
     * Run the validation rule.
     */
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail,
    ): void {
        if (! $value instanceof UploadedFile) {
            return;
        }

        $mimeType = $value->getMimeType();

        $allowedTypes = [
            'image/jpeg' => IMAGETYPE_JPEG,
            'image/png' => IMAGETYPE_PNG,
            'image/webp' => IMAGETYPE_WEBP,
        ];

        if (! array_key_exists($mimeType, $allowedTypes)) {
            return;
        }

        $imageInfo = @getimagesize($value->getRealPath());

        if (
            $imageInfo === false
            || ($imageInfo[2] ?? null) !== $allowedTypes[$mimeType]
        ) {
            $fail('File gambar tidak valid atau tidak dapat dibaca.');

            return;
        }

        if (
            $imageInfo[0] > self::MAX_WIDTH
            || $imageInfo[1] > self::MAX_HEIGHT
        ) {
            $fail('Dimensi gambar melebihi batas maksimum 4000 × 4000 piksel.');
        }
    }
}
