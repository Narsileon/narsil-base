<?php

declare(strict_types=1);

namespace Narsil\Base\Services\Assets;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use Intervention\Image\Exceptions\DecoderException;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use Narsil\Base\Enums\FileExtensionEnum;
use Narsil\Base\Models\Storages\Asset;
use RuntimeException;

#endregion

final class AssetImageService
{
    #region PUBLIC METHODS

    /**
     * @param string $path
     *
     * @return bool
     */
    public static function supports(string $path): bool
    {
        return in_array(Str::lower(pathinfo($path, PATHINFO_EXTENSION)), [
            FileExtensionEnum::JPG->value,
            FileExtensionEnum::JPEG->value,
            FileExtensionEnum::PNG->value,
            FileExtensionEnum::WEBP->value,
        ], true);
    }

    /**
     * @param Asset|array<string,mixed> $asset
     * @param string $sizes
     *
     * @return ComponentAttributeBag
     */
    public function attributes(Asset|array $asset, string $sizes = '100vw'): ComponentAttributeBag
    {
        if ($asset instanceof Asset)
        {
            $asset = $asset->toArray();
        }

        $attributes = [];
        $path = Arr::get($asset, Asset::PATH);

        if (is_string($path) && $path !== '')
        {
            $sources = $this->responsive(
                Arr::get($asset, Asset::ATTRIBUTE_RESPONSIVE) ?? Arr::get($asset, Asset::SOURCES),
            ) ?? [];
            $source = Arr::last($sources);
            $url = Storage::disk('public')->url($path);

            if ($source)
            {
                $dimensions = [
                    Asset::HEIGHT => $source[Asset::HEIGHT],
                    Asset::WIDTH => $source[Asset::WIDTH],
                ];
                $url = $source['url'];
            }
            else
            {
                $height = Arr::get($asset, Asset::HEIGHT);
                $width = Arr::get($asset, Asset::WIDTH);

                if (is_numeric($height) && (int) $height > 0 && is_numeric($width) && (int) $width > 0)
                {
                    $dimensions = [
                        Asset::HEIGHT => (int) $height,
                        Asset::WIDTH => (int) $width,
                    ];
                }
                else
                {
                    $dimensions = $this->dimensions($path);
                }
            }

            $imageSizes = null;
            $srcset = null;

            if ($sources !== [])
            {
                $imageSizes = $sizes;
                $srcset = Collection::make($sources)
                    ->map(function (array $source): string
                    {
                        return $source['url'] . ' ' . $source[Asset::WIDTH] . 'w';
                    })
                    ->implode(', ');
            }

            $attributes = [
                'alt' => (string) Arr::get($asset, Asset::ALT, ''),
                Asset::HEIGHT => Arr::get($dimensions, Asset::HEIGHT),
                'sizes' => $imageSizes,
                'src' => $url,
                'srcset' => $srcset,
                Asset::WIDTH => Arr::get($dimensions, Asset::WIDTH),
            ];
        }

        return new ComponentAttributeBag()->merge($attributes);
    }

    /**
     * @param string $path
     * @param array<string,float|int> $crop
     *
     * @return array<int,array<string,int|string>>
     */
    public function cached(string $path, array $crop): array
    {
        $disk = Storage::disk('public');

        $key = 'responsive-images:' . hash('sha256', json_encode([
            $path,
            $disk->lastModified($path),
            $disk->size($path),
            $crop,
            Config::array('narsil.images.widths'),
        ]));

        $sources = Cache::get($key);

        if (is_array($sources))
        {
            foreach ($sources as $source)
            {
                if (!$disk->exists($source[Asset::PATH]))
                {
                    $sources = null;
                    break;
                }
            }
        }

        if (!is_array($sources))
        {
            $sources = $this->generate($path, $crop);
            Cache::forever($key, $sources);
        }

        return $sources;
    }

    /**
     * @param string $path
     *
     * @return array<string,int>|null
     */
    public function dimensions(string $path): ?array
    {
        $dimensions = null;

        $disk = Storage::disk('public');

        if (self::supports($path) && $disk->exists($path))
        {
            try
            {
                $image = ImageManager::imagick(autoOrientation: true)->read($disk->get($path));

                $dimensions = [
                    Asset::HEIGHT => $image->height(),
                    Asset::WIDTH => $image->width(),
                ];
            }
            catch (DecoderException)
            {
                $dimensions = null;
            }
        }

        return $dimensions;
    }

    /**
     * @param string $path
     * @param array<string,float|int> $crop
     *
     * @return array<int,array<string,int|string>>
     */
    public function generate(string $path, array $crop): array
    {
        $this->validateCrop($crop);

        $disk = Storage::disk('public');
        $extension = FileExtensionEnum::WEBP->value;

        if (!self::supports($path))
        {
            throw new InvalidArgumentException('The asset is not a supported image.');
        }

        $contents = $disk->get($path);

        if (!is_string($contents))
        {
            throw new RuntimeException('The original image could not be read.');
        }

        $image = ImageManager::imagick(autoOrientation: true)->read($contents);
        $originalWidth = $image->width();
        $originalHeight = $image->height();
        $left = (int) floor($crop['x'] * $originalWidth);
        $top = (int) floor($crop['y'] * $originalHeight);
        $width = min($originalWidth - $left, max(1, (int) round($crop['width'] * $originalWidth)));
        $height = min($originalHeight - $top, max(1, (int) round($crop['height'] * $originalHeight)));
        $image->crop($width, $height, $left, $top);

        $key = hash('sha256', 'v4:' . $extension . ':' . hash('sha256', $contents) . ':' . Arr::join([$left, $top, $width, $height], ':'));
        $widths = Collection::make(Config::array('narsil.images.widths'))
            ->filter(function (mixed $candidate): bool
            {
                return is_int($candidate) && $candidate > 0;
            })
            ->map(function (int $candidate) use ($width): int
            {
                return min($candidate, $width);
            })
            ->unique()
            ->sort()
            ->values()
            ->all();
        if ($widths === [])
        {
            throw new InvalidArgumentException('At least one positive responsive image width must be configured.');
        }

        $sources = [];

        foreach ($widths as $targetWidth)
        {
            $derivative = clone $image;
            $derivative->scaleDown(width: $targetWidth);
            $targetPath = "responsive-images/{$key}/{$targetWidth}.{$extension}";

            if (!$disk->exists($targetPath) && !$disk->put($targetPath, (string) $derivative->encodeByExtension($extension)))
            {
                throw new RuntimeException('The responsive image could not be written.');
            }

            $sources[] = [
                Asset::HEIGHT => $derivative->height(),
                Asset::PATH => $targetPath,
                Asset::WIDTH => $derivative->width(),
            ];
        }

        return $sources;
    }

    /**
     * @param array<int,array<string,int|string>>|null $sources
     *
     * @return array<int,array<string,int|string>>|null
     */
    public function responsive(?array $sources): ?array
    {
        $resolvedSources = null;

        if ($sources)
        {
            $disk = Storage::disk('public');
            $resolvedSources = Collection::make($sources)
                ->map(function (array $source) use ($disk): array
                {
                    return [
                        ...$source,
                        'url' => $disk->url($source[Asset::PATH]),
                    ];
                })
                ->all();
        }

        return $resolvedSources;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,float|int> $crop
     *
     * @return void
     */
    private function validateCrop(array $crop): void
    {
        foreach (['x', 'y', 'width', 'height'] as $key)
        {
            if (!isset($crop[$key]) || !is_numeric($crop[$key]) || !is_finite((float) $crop[$key]))
            {
                throw new InvalidArgumentException('Crop coordinates must be finite numbers.');
            }
        }

        if ($crop['x'] < 0 || $crop['y'] < 0 || $crop['width'] <= 0 || $crop['height'] <= 0 || $crop['x'] + $crop['width'] > 1 || $crop['y'] + $crop['height'] > 1)
        {
            throw new InvalidArgumentException('Crop coordinates must lie within the image.');
        }
    }

    #endregion
}
