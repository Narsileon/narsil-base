<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Hooks\Assets;

#region USE

use Illuminate\Http\UploadedFile;
use Narsil\Base\Contracts\ModelHook;
use Narsil\Base\Http\Data\ModelHookContext;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Assets\AssetFileService;
use Narsil\Base\Services\Assets\AssetImageService;

#endregion

final class AssetStoreHook implements ModelHook
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function handle(ModelHookContext $context): void
    {
        $file = $context->attributes[Asset::ATTRIBUTE_FILE] ?? null;

        unset($context->attributes[Asset::ATTRIBUTE_FILE]);

        if ($file instanceof UploadedFile)
        {
            $storedAttributes = app(AssetFileService::class)->store($file);

            $context->attributes = collect($context->attributes)
                ->merge($storedAttributes)
                ->all();
        }
        elseif (
            $context->model instanceof Asset
            && (!$context->model->{Asset::SOURCES} || !$context->model->{Asset::HEIGHT} || !$context->model->{Asset::WIDTH})
            && AssetImageService::supports($context->model->{Asset::PATH})
        ) {
            $attributes = [];

            if (!$context->model->{Asset::SOURCES})
            {
                $attributes[Asset::SOURCES] = app(AssetImageService::class)->generate($context->model->{Asset::PATH}, [
                    'height' => 1,
                    'width' => 1,
                    'x' => 0,
                    'y' => 0,
                ]);
            }

            if (!$context->model->{Asset::HEIGHT} || !$context->model->{Asset::WIDTH})
            {
                $dimensions = app(AssetImageService::class)->dimensions($context->model->{Asset::PATH});

                if ($dimensions)
                {
                    $attributes = collect($attributes)
                        ->merge($dimensions)
                        ->all();
                }
            }

            $context->attributes = collect($context->attributes)
                ->merge($attributes)
                ->all();
        }
    }

    #endregion
}
