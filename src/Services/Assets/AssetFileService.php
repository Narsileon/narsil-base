<?php

declare(strict_types=1);

namespace Narsil\Base\Services\Assets;

#region USE

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Narsil\Base\Enums\FileExtensionEnum;
use Narsil\Base\Enums\FileMimeEnum;
use Narsil\Base\Models\Storages\Asset;
use RuntimeException;
use Throwable;

#endregion

final class AssetFileService
{
    #region PUBLIC METHODS

    /**
     * @param UploadedFile $file
     *
     * @return array<string,mixed>
     */
    public function store(UploadedFile $file): array
    {
        $disk = Storage::disk('public');
        $height = null;
        $width = null;

        if (in_array($file->getMimeType(), [
            FileMimeEnum::IMAGE_JPEG->value,
            FileMimeEnum::IMAGE_PNG->value,
            FileMimeEnum::IMAGE_WEBP->value,
        ], true))
        {
            $image = ImageManager::imagick(autoOrientation: true)->read($file->getPathname());
            $height = $image->height();
            $path = 'assets/' . Str::uuid() . '.' . FileExtensionEnum::WEBP->value;
            $width = $image->width();

            if (!$disk->put($path, (string) $image->toWebp(quality: 85)))
            {
                throw new RuntimeException('The image could not be stored.');
            }
        }
        else
        {
            $path = $file->storePublicly('assets', 'public');
        }

        if (!is_string($path))
        {
            throw new RuntimeException('The asset could not be stored.');
        }

        $sources = null;

        try
        {
            if (AssetImageService::supports($path))
            {
                $sources = app(AssetImageService::class)->generate($path, [
                    'height' => 1,
                    'width' => 1,
                    'x' => 0,
                    'y' => 0,
                ]);
            }
        }
        catch (Throwable $exception)
        {
            Storage::disk('public')->delete($path);

            throw $exception;
        }

        return [
            Asset::HEIGHT => $height,
            Asset::PATH => $path,
            Asset::SOURCES => $sources,
            Asset::WIDTH => $width,
        ];
    }

    #endregion
}
