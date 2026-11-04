<?php

declare(strict_types=1);

namespace Narsil\Base\Services\Assets;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Narsil\Base\Models\Storages\Asset;

#endregion

final class AssetOptionService
{
    #region PUBLIC METHODS

    /**
     * @param Asset $asset
     *
     * @return string|null
     */
    public static function imageUrl(Asset $asset): ?string
    {
        $path = $asset->{Asset::PATH};

        if (!AssetImageService::supports($path))
        {
            return null;
        }

        return Storage::disk('public')->url($asset->{Asset::PATH});
    }

    /**
     * @param Asset $asset
     *
     * @return string|null
     */
    public static function previewUrl(Asset $asset): ?string
    {
        $path = $asset->{Asset::PATH};

        if (!AssetImageService::supports($path))
        {
            return null;
        }

        $preview = Arr::get($asset->{Asset::SOURCES}, '0.' . Asset::PATH, $path);

        if (!is_string($preview) || $preview === '')
        {
            $preview = $path;
        }

        return Storage::disk('public')->url($preview);
    }

    /**
     * @param array<int,mixed> $values
     *
     * @return array<int,array<string,mixed>>
     */
    public function selected(array $values): array
    {
        $ids = [];

        foreach ($values as $value)
        {
            if (is_string($value) && Str::startsWith($value, Asset::TABLE . '-'))
            {
                $id = Str::after($value, Asset::TABLE . '-');

                if (Str::isUuid($id))
                {
                    $ids[] = $id;
                }
            }
        }

        return Asset::query()->whereKey(array_unique($ids))->get()->map(function (Asset $asset): array
        {
            return [
                'imageUrl' => self::imageUrl($asset),
                'label' => $asset->{Asset::ATTRIBUTE_FILENAME},
                'preview' => self::previewUrl($asset),
                'value' => Asset::TABLE . '-' . $asset->getKey(),
            ];
        })->all();
    }

    #endregion
}
