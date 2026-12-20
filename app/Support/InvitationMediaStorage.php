<?php

namespace App\Support;

use App\Models\Invitation;
use App\Models\InvitationMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class InvitationMediaStorage
{
    /**
     * @return array{
     *     path: string,
     *     responsive_variants: list<array{path: string, width: int, height: int, file_size: int}>,
     *     width: int,
     *     height: int,
     *     file_size: int,
     *     mime_type: string
     * }
     */
    public function store(Invitation $invitation, UploadedFile $upload): array
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Dukungan WebP pada ekstensi GD tidak tersedia.');
        }

        $temporaryPath = $upload->getRealPath();

        if ($temporaryPath === false) {
            throw new RuntimeException('File foto sementara tidak dapat dibaca.');
        }

        $sourceContents = file_get_contents($temporaryPath);
        $sourceImage = $sourceContents === false ? false : @imagecreatefromstring($sourceContents);

        if (! $sourceImage instanceof \GdImage) {
            throw new RuntimeException('Konten foto tidak dapat diproses.');
        }

        $sourceImage = $this->orient($sourceImage, $temporaryPath);
        $targetWidths = array_map('intval', config('invitation-media.responsive_widths', [640, 1280, 1600]));
        sort($targetWidths);

        $basePath = 'invitations/'.$invitation->getKey().'/media/'.Str::uuid();
        $storedVariants = [];
        $storedPaths = [];

        try {
            foreach (array_unique($targetWidths) as $targetWidth) {
                $processedImage = $this->scaleDown($sourceImage, $targetWidth);
                $width = imagesx($processedImage);
                $height = imagesy($processedImage);
                $lastVariant = $storedVariants[array_key_last($storedVariants)] ?? null;

                if ($lastVariant !== null && $lastVariant['width'] === $width && $lastVariant['height'] === $height) {
                    imagedestroy($processedImage);

                    continue;
                }

                try {
                    $bytes = $this->encodeWebp($processedImage);
                } finally {
                    imagedestroy($processedImage);
                }
                $path = $basePath.'-'.$width.'.webp';
                $storedPaths[] = $path;

                if (! Storage::disk($this->disk())->put($path, $bytes)) {
                    throw new RuntimeException('Foto tidak dapat disimpan ke disk media.');
                }

                $storedVariants[] = [
                    'path' => $path,
                    'width' => $width,
                    'height' => $height,
                    'file_size' => strlen($bytes),
                ];
            }
        } catch (Throwable $exception) {
            $this->deletePaths($invitation->getKey(), $storedPaths);

            throw $exception;
        } finally {
            imagedestroy($sourceImage);
        }

        $mainVariant = $storedVariants[array_key_last($storedVariants)] ?? null;

        if ($mainVariant === null) {
            throw new RuntimeException('Foto tidak menghasilkan varian yang dapat disimpan.');
        }

        return [
            'path' => $mainVariant['path'],
            'responsive_variants' => array_values(array_slice($storedVariants, 0, -1)),
            'width' => $mainVariant['width'],
            'height' => $mainVariant['height'],
            'file_size' => $mainVariant['file_size'],
            'mime_type' => 'image/webp',
        ];
    }

    /** @param list<string> $paths */
    public function deletePaths(int $invitationId, array $paths): void
    {
        $prefix = 'invitations/'.$invitationId.'/media/';
        $safePaths = array_values(array_unique(array_filter(
            $paths,
            static fn (mixed $path): bool => is_string($path)
                && preg_match('/\\A'.preg_quote($prefix, '/').'[A-Fa-f0-9-]+-\\d+\\.webp\\z/', $path) === 1,
        )));

        if ($safePaths !== []) {
            Storage::disk($this->disk())->delete($safePaths);
        }
    }

    public function delete(InvitationMedia $media): void
    {
        $this->deletePaths($media->invitation_id, $media->storagePaths());
    }

    private function disk(): string
    {
        return (string) config('invitation-media.disk', 'public');
    }

    private function orient(\GdImage $image, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $metadata = @exif_read_data($path);
        $orientation = is_array($metadata) ? (int) ($metadata['Orientation'] ?? 1) : 1;

        return match ($orientation) {
            2 => $this->flip($image, IMG_FLIP_HORIZONTAL),
            3 => $this->rotate($image, 180),
            4 => $this->flip($image, IMG_FLIP_VERTICAL),
            5 => $this->flip($this->rotate($image, 270), IMG_FLIP_HORIZONTAL),
            6 => $this->rotate($image, 270),
            7 => $this->flip($this->rotate($image, 90), IMG_FLIP_HORIZONTAL),
            8 => $this->rotate($image, 90),
            default => $image,
        };
    }

    private function flip(\GdImage $image, int $direction): \GdImage
    {
        if (! imageflip($image, $direction)) {
            throw new RuntimeException('Orientasi foto tidak dapat diproses.');
        }

        return $image;
    }

    private function rotate(\GdImage $image, int $degrees): \GdImage
    {
        $background = imagecolorallocatealpha($image, 0, 0, 0, 127);
        $rotatedImage = imagerotate($image, $degrees, $background);

        if (! $rotatedImage instanceof \GdImage) {
            throw new RuntimeException('Orientasi foto tidak dapat diproses.');
        }

        imagedestroy($image);

        return $rotatedImage;
    }

    private function scaleDown(\GdImage $image, int $maximumDimension): \GdImage
    {
        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);
        $scale = min(1, $maximumDimension / $originalWidth, $maximumDimension / $originalHeight);
        $width = max(1, (int) round($originalWidth * $scale));
        $height = max(1, (int) round($originalHeight * $scale));
        $scaledImage = imagecreatetruecolor($width, $height);

        if (! $scaledImage instanceof \GdImage) {
            throw new RuntimeException('Ruang untuk memproses ukuran foto tidak tersedia.');
        }

        imagealphablending($scaledImage, false);
        imagesavealpha($scaledImage, true);
        $transparent = imagecolorallocatealpha($scaledImage, 0, 0, 0, 127);
        imagefilledrectangle($scaledImage, 0, 0, $width, $height, $transparent);
        imagecopyresampled($scaledImage, $image, 0, 0, 0, 0, $width, $height, $originalWidth, $originalHeight);

        return $scaledImage;
    }

    private function encodeWebp(\GdImage $image): string
    {
        ob_start();

        try {
            $encoded = imagewebp($image, null, (int) config('invitation-media.webp_quality', 82));
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (! $encoded || ! is_string($bytes) || $bytes === '') {
            throw new RuntimeException('Foto tidak dapat dikonversi ke WebP.');
        }

        return $bytes;
    }
}
